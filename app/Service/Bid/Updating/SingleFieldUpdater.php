<?php

namespace App\Service\Bid\Updating;

use App\Models\Bid;
use App\Models\Person;
use App\Helpers\Helper;
use Illuminate\Support\Str;
use App\Models\Shareholder;
use App\Enums\PersonTypeEnum;
use Illuminate\Database\Eloquent\Model;

class SingleFieldUpdater
{
    
    /**
     * @var \App\Service\Bid\Updating\RelationsUpdater
     */
    protected RelationsUpdater $relationsUpdater;
    
    public function __construct()
    {
        $this->relationsUpdater = new RelationsUpdater();
    }
    
    /**
     * @param \App\Models\Bid $bid
     * @param array           $data
     *
     * @return void
     */
    public function updateByModelPaths(Bid $bid, array $data): void
    {
        foreach ($data['fields'] as $modelPath => $value) {
            $modelName = (string)Str::of($modelPath)->before('.');
            $fieldName = Helper::customSnake((string)Str::of($modelPath)->after('.'));
            
            // если доля приходит в запятой, то преобразуем для корректной записи в базу
            if ($fieldName === 'share') {
                $value = str_replace(',', '.', $value);
            }
    
            switch ($modelName) {
                case 'bid':
                    $this->updateModel($bid, $fieldName, $value);
                    break;
                case 'extendedBid':
                    $this->updateModel($bid->extended, $fieldName, $value);
                    break;
                case 'principal':
                    $this->updateModel($bid->principal, $fieldName, $value);
                    break;
                case 'customer':
                    $this->updateModel($bid->customer, $fieldName, $value);
                    break;
                case 'shareholder':
                    $this->updateShareholder($bid, $fieldName, $value, $data['inn']);
                    break;
                case 'beneficiary':
                    $this->updateBeneficiary($bid, $fieldName, $value, $data['inn']);
                    break;
                case 'director':
                    $this->updateDirector($bid, $fieldName, $value);
                    break;
                case 'signer':
                    $this->updateSigner($bid, $fieldName, $value);
                    break;
                case 'balances':
                    $this->updateBalances($bid, $fieldName, $value, $data['year'], $data['quarter']);
                    break;
            }
        }
    }
    
    /**
     * @param \Illuminate\Database\Eloquent\Model $model
     * @param string                              $key
     * @param mixed                               $value
     *
     * @return void
     */
    protected function updateModel(Model $model, string $key, mixed $value): void
    {
        $model->{$key} = $value;
        $model->save();
    }
    
    /**
     * @param \App\Models\Bid $bid
     * @param string          $key
     * @param mixed           $value
     *
     * @return void
     */
    protected function updateDirector(Bid $bid, string $key, mixed $value): void
    {
        /** @var Person $director */
        $director = $bid->principal->director;
        if (!$director) {
            $director = $bid->principal->persons()->create(['type' => PersonTypeEnum::DIRECTOR]);
        }
        $director->{$key} = $value;
        $director->save();
    }
    
    /**
     * @param \App\Models\Bid $bid
     * @param string          $key
     * @param mixed           $value
     *
     * @return void
     */
    protected function updateSigner(Bid $bid, string $key, mixed $value): void
    {
        /** @var Person $director */
        $signer = $bid->principal->signer;
        if (!$signer) {
            $signer = $bid->principal->persons()->create(['type' => PersonTypeEnum::SIGNER]);
        }
        $signer->{$key} = $value;
        $signer->save();
    }
    
    /**
     * @param \App\Models\Bid $bid
     * @param string          $fieldName
     * @param mixed           $value
     * @param string          $inn
     *
     * @return void
     */
    protected function updateShareholder(Bid $bid, string $fieldName, mixed $value, string $inn): void
    {
        /** @var Shareholder $shareholder */
        $shareholder = $bid->principal->shareholders->load('unit')
            ->first(function (Shareholder $holder) use ($inn) {
                return $holder->unit->inn === $inn;
            });
        
        if ($shareholder === null) {
            $this->relationsUpdater->createOrUpdateShareholder($bid, ['inn' => $inn]);
            return;
        }
        
        if ($fieldName === 'share') {
            $shareholder->share = $value;
            $shareholder->save();
            return;
        }
        
        if ($fieldName === 'full_name' && is_a($shareholder->unit, Person::class)) {
            $fio = Helper::getFioClient($value);
            $shareholder->unit->first_name = $fio['firstName'];
            $shareholder->unit->last_name = $fio['lastName'];
            $shareholder->unit->middle_name = $fio['middleName'];
        } else {
            $shareholder->unit->{$fieldName} = $value;
        }
        
        $shareholder->unit->save();
    }
    
    /**
     * @param \App\Models\Bid $bid
     * @param string          $fieldName
     * @param mixed           $value
     * @param null|string     $inn
     *
     * @return void
     */
    protected function updateBeneficiary(Bid $bid, string $fieldName, mixed $value, string $inn = null): void
    {
        if ($inn === null && $fieldName === 'inn') {
            $this->relationsUpdater->createOrUpdateBeneficiary($bid, [$fieldName => $value]);
            return;
        }
        
        $beneficiary = $bid->principal->beneficiaries()->where('inn', $inn)->first();
        
        if ($beneficiary === null) {
            return;
        }
        
        $beneficiary->{$fieldName} = $value;
        $beneficiary->save();
    }
    
    /**
     * @param \App\Models\Bid $bid
     * @param string          $fieldName
     * @param mixed           $value
     * @param int             $year
     * @param int             $quarter
     *
     * @return void
     */
    protected function updateBalances(Bid $bid, string $fieldName, mixed $value, int $year, int $quarter): void
    {
        $balances = $bid->principal->financialDatas()->where('year', $year)->where('quarter', $quarter)->first();
        
        if ($balances === null) {
            return;
        }
        
        $balances->{$fieldName} = $value;
        $balances->save();
    }
}
