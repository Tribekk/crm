<?php

namespace App\Service\Bid\Updating;

use App\Models\Bid;
use App\Models\Person;
use App\Models\Entity;
use App\Helpers\Helper;
use App\Models\Shareholder;
use Illuminate\Support\Str;
use App\Enums\PersonTypeEnum;
use App\Enums\DocumentTypeEnum;
use Illuminate\Support\Facades\DB;

class RelationsUpdater
{
    
    /**
     * @param \App\Models\Bid $bid
     * @param array           $data
     *
     * @return void
     * @throws \Exception
     */
    public function delete(Bid $bid, array $data): void
    {
        # Наименования связи(relation) будет префиксом в каждом ключе, через dot notation
        # Например shareholder.fullName
        $relationName = (string)Str::of(array_keys($data)[0])->before('.');
        
        $data = collect($data)->mapWithKeys(function ($value, $key) {
            $filteredKey = Helper::customSnake((string)Str::of($key)->after('.'));
            return [$filteredKey => $value];
        })->toArray();
        
        match ($relationName) {
            'shareholder' => $this->deleteShareholder($bid, $data['inn']),
            'beneficiary' => $this->deleteBeneficiary($bid, $data['inn']),
        };
    }
    
    
    /**
     * @param \App\Models\Bid $bid
     * @param array           $data
     * @param null|string     $originalInn - ИНН той записи, которую требуется обновить.
     *                                       Если не указано ИНН берется из массива data.
     *                                       Сделано для того чтобы можно было обновить ИНН у какой либо записи
     *
     * @return void
     */
    public function createOrUpdate(Bid $bid, array $data, string $originalInn = null): void
    {
        # Наименования связи(relation) будет префиксом в каждом ключе, через dot notation
        # Например shareholder.fullName
        $relationName = (string)Str::of(array_keys($data)[0])->before('.');
        
        $data = collect($data)->mapWithKeys(function ($value, $key) {
            $filteredKey = Helper::customSnake((string)Str::of($key)->after('.'));
            return [$filteredKey => $value];
        })->toArray();
        
        match ($relationName) {
            'shareholder' => $this->createOrUpdateShareholder($bid, $data, $originalInn),
            'beneficiary' => $this->createOrUpdateBeneficiary($bid, $data, $originalInn),
        };
    }
    
    /**
     * @param \App\Models\Bid $bid
     * @param array           $data
     * @param null|string     $originalInn
     *
     * @return void
     */
    public function createOrUpdateShareholder(Bid $bid, array $data, string $originalInn = null): void
    {
        if (empty($data['inn'])) {
            return;
        }
        
        DB::transaction(function () use ($bid, $data, $originalInn) {
            
            /** @var Shareholder $shareholder */
            $shareholder = $bid->principal->shareholders->load('unit')
                ->first(function (Shareholder $holder) use ($originalInn) {
                    return $holder->unit->inn === $originalInn;
                });
            
            if ($shareholder === null) {
                $holderType = Helper::isIP($originalInn) ? Person::class : Entity::class;
                $shareholder = new Shareholder(['entity_id' => $bid->principal->id, 'shareholder_type' => $holderType]);
                
                $unit = new $holderType(['inn' => $data['inn']]);
            } else {
                $unit = $shareholder->unit;
            }
            
            if ($unit instanceof Person) {
                $parts = Helper::getFioClient($data['full_name']);
                
                $unit->fill(
                    [
                        'first_name' => $data['first_name'] ?? $parts['firstName'],
                        'last_name' => $data['last_name'] ?? $parts['lastName'],
                        'middle_name' => $data['middle_name'] ?? $parts['middleName'],
                        'type' => PersonTypeEnum::SHAREHOLDER,
                        'inn' => $data['inn'],
                    ]
                );
            } elseif ($unit instanceof Entity) {
                $unit->full_name = $data['full_name'];
                $unit->short_name = $data['full_name'];
                $unit->inn = $data['inn'];
            }
            
            $unit->save();
            $shareholder->unit()->associate($unit);
            $shareholder->is_resident = $data['is_resident'] ?? true;
            $shareholder->share = $data['share'];
            $shareholder->save();
        });
    }
    
    /**
     * @param \App\Models\Bid $bid
     * @param string          $inn
     *
     * @return void
     * @throws \Exception
     */
    protected function deleteShareholder(Bid $bid, string $inn): void
    {
        /** @var Shareholder $shareholder */
        $shareholder = $bid->principal->shareholders->load('unit')
            ->first(function (Shareholder $holder) use ($inn) {
                return $holder->unit->inn === $inn;
            });
        
        if ($shareholder === null) {
            return;
        }
        
        $shareholder->delete();
    }
    
    /**
     * @param \App\Models\Bid $bid
     * @param array           $data
     * @param null|string     $originalInn
     *
     * @return void
     */
    public function createOrUpdateBeneficiary(Bid $bid, array $data, string $originalInn = null): void
    {
        if (empty($data['inn'])) {
            return;
        }
        
        DB::transaction(function () use ($bid, $data, $originalInn) {
            /** @var Person $beneficiary */
            $beneficiary = $bid->principal->beneficiaries()->where('inn', $originalInn)->first();
            
            if ($beneficiary === null) {
                $beneficiary = new Person(['type' => PersonTypeEnum::BENEFICIARY]);
            }
            
            $beneficiary->first_name = $data['first_name'];
            $beneficiary->last_name = $data['last_name'];
            $beneficiary->middle_name = $data['middle_name'];
            $beneficiary->gender = $data['gender'] ?? null;
            $beneficiary->inn = $data['inn'] ?? null;
            $beneficiary->share = $data['share'] ?? 0;
            $beneficiary->is_public_person = $data['is_public_person'] ?? false;
            $beneficiary->executive = ['fio' => $data['relative_fio'] ?? null, 'position' => $data['relative_position'] ?? null, 'relationship' => $data['relativeRelationship'] ?? null];
            $beneficiary->citizenship = $data['citizenship'] ?? null;
            $beneficiary->document_type = $data['document_type'] ?? DocumentTypeEnum::PASSPORT;
            $beneficiary->birth_date = $data['birth_date'] ?? null;
            $beneficiary->birth_place = $data['birth_place'] ?? null;
            $beneficiary->document_series = $data['document_series'] ?? null;
            $beneficiary->document_number = $data['document_number'] ?? null;
            $beneficiary->document_date = $data['document_date'] ?? null;
            $beneficiary->document_code = $data['document_code'] ?? null;
            $beneficiary->document_issued = $data['document_issued'] ?? null;
            $beneficiary->address = $data['address'] ?? [];
            $beneficiary->real_address = $data['real_address'] ?? [];
            $beneficiary->is_guarantor = $data['is_guarantor'] ?? false;
            $beneficiary->snils = $data['snils'] ?? null;
            $beneficiary->contact_phone = $data['contact_phone'] ?? null;
            $beneficiary->contact_phone_secondary = $data['contact_phoneSecondary'] ?? null;
            $beneficiary->real_address_status = $data['real_address_status'] ?? null;
            $beneficiary->other_boards_of_directors = $data['other_boards_of_directors'] ?? false;
            $beneficiary->power_document = $data['power_document'] ?? [];
            $beneficiary->has_over_25_percent_share = $data['has_over_25_percent_share'] ?? false;
            $beneficiary->can_control = $data['can_control'] ?? false;
            $beneficiary->can_decide = $data['can_decide'] ?? false;
            $beneficiary->can_influence_profit = $data['can_influence_profit'] ?? false;
            $beneficiary->can_influence_decisions = $data['can_influence_decision'] ?? false;
            
            $beneficiary->save();
            
            $bid->principal->persons()->syncWithoutDetaching([$beneficiary->id]);
        });
    }
    
    /**
     * @param \App\Models\Bid $bid
     * @param string          $inn
     *
     * @return void
     */
    protected function deleteBeneficiary(Bid $bid, string $inn): void
    {
        /** @var Person $beneficiary */
        $beneficiary = $bid->principal->beneficiaries()
            ->where('inn', $inn)
            ->first();
        
        if ($beneficiary === null) {
            return;
        }
        
        $beneficiary->delete();
    }
    
}