<?php

namespace App\Service\Bid\DataSpread;

use App\Enums\BidStatusEnum;
use App\Models\Bids\Bid;
use App\Models\Document;
use App\Enums\PersonTypeEnum;
use Illuminate\Support\Collection;
use App\Models\JSONStructures\Shareholder\Share;

class DataSpreader
{

    /**
     * Статусы заявок, в которых будет произведено обновление данных
     *
     * @var array
     */
    private array $spreadStatuses = [
        BidStatusEnum::DRAFT,
        BidStatusEnum::RETURNED_TO_REWORK,
    ];

    /**
     * Отфильтрованный список заявок, по которому будет произведено обновление
     *
     * @var \Illuminate\Support\Collection
     */
    private Collection $filteredBids;

    /**
     * @param \App\Models\Bid                $bid
     * @param \Illuminate\Support\Collection $bidList
     */
    public function __construct(
        private Bid         $bid,
        private Collection $bidList,
    ) {
        $this->applyFilter();
    }

    /**
     * Задать статусы заявок, в которых можно обновлять данные
     *
     * @param array $list
     *
     * @return DataSpreader
     */
    public function setStatusesToSpread(...$list): self
    {
        $this->spreadStatuses = $list;
        $this->applyFilter();

        return $this;
    }

    /**
     * @return \App\Service\Bid\DataSpread\DataSpreader
     * @throws \Exception
     */
    public function spreadData(): DataSpreader
    {
        return $this->spreadExtended()
            ->spreadPrincipal()
            ->spreadPrincipalLicenses()
            ->spreadDirectorAndSigner()
            ->spreadShareholders()
            ->spreadBeneficiaries()
            ->spreadFinancialData()
            ->spreadCustomer();
    }

    /**
     * @return \App\Service\Bid\DataSpread\DataSpreader
     */
    public function spreadExtended(): DataSpreader
    {
        # Копировать информацию из extended_bids можно только если это мультибанк-мастер заявка
        if (!$this->bid->is_multi_bank_master_bid) {
            return $this;
        }

        $sourceData = collect($this->bid->extended->toArray())
            ->forget(['id', 'bid_id'])
            ->toArray();

        /** @var \App\Models\Bid $bid */
        foreach ($this->filteredBids as $bid) {
            $bid->extended->update($sourceData);
        }

        return $this;
    }

    /**
     * @return $this
     */
    protected function spreadPrincipal(): DataSpreader
    {
        $sourceData = collect($this->bid->principal->toArray())
            ->forget(['id'])
            ->toArray();

        /** @var \App\Models\Bid $bid */
        foreach ($this->filteredBids as $bid) {
            $bid->principal->update($sourceData);
        }

        return $this;
    }

    /**
     * @return $this
     */
    protected function spreadPrincipalLicenses(): DataSpreader
    {
        $sourceLicenses = $this->bid->principal->licenseList;

        /** @var \App\Models\Bid $bid */
        foreach ($this->filteredBids as $bid) {
            $list = new Collection();
            $currentLicenses = $bid->principal->licenseList;

            /** @var EntityLicense $license */
            foreach ($sourceLicenses as $license) {
                if (empty($license->number) || empty($license->source)) {
                    continue;
                }

                $currentLicense = $currentLicenses->first(function (EntityLicense $entityLicense) use ($license) {
                    return $entityLicense->number === $license->number
                        && $entityLicense->source === $license->source;
                });

                $licenseData = collect($license->toArray())->forget(['id', 'entity_id', 'created_at', 'updated_at']);
                if ($currentLicense === null) {
                    $currentLicense = $bid->principal->licenseList()->create($licenseData->toArray());
                } else {
                    $currentLicense->fill($licenseData->toArray())->save();
                }

                $list->push($currentLicense);
            }

            $idsToDelete = $currentLicenses->pluck('id')->diff($list->pluck('id'));
            $bid->principal->licenseList()->whereIn('id', $idsToDelete)->delete();
        }
        return $this;
    }

    /**
     * @throws \Exception
     */
    protected function spreadShareholders(): DataSpreader
    {
        $sourceShareholders = $this->bid->principal->shareholders->load('unit');

        /** @var \App\Models\Bid $bid */
        foreach ($this->filteredBids as $bid) {
            $list = new Collection();
            $currentShareholders = $bid->principal->shareholders->load('unit');

            /** @var Shareholder $sourceShareholder */
            foreach ($sourceShareholders as $sourceShareholder) {
                if (empty($sourceShareholder->unit->inn)) {
                    continue;
                }

                $holderType = get_class($sourceShareholder->unit);
                $data = collect($sourceShareholder->unit->toArray())
                    ->forget(['id'])
                    ->toArray();

                /** @var Shareholder $holder */
                $holder = $currentShareholders->first(function (Shareholder $holder) use ($sourceShareholder) {
                        return $holder->unit->inn === $sourceShareholder->unit->inn;
                }) ?? new Shareholder(['entity_id' => $bid->principal_id, 'shareholder_type' => $holderType]);

                $holder->is_resident = $sourceShareholder->is_resident;
                $holder->share = new Share($sourceShareholder->share);

                $unit = $holder->unit;

                if ($sourceShareholder->isPerson()) {
                    $data['type'] = PersonTypeEnum::SHAREHOLDER;
                }
                if ($unit === null) {
                    $unit = new $holderType($data);
                } else {
                    $unit->fill($data);
                }

                $unit->save();
                $holder->unit()->associate($unit);
                $holder->save();

                $list->push($holder);
            }

            $shareholderIdsToDelete = $currentShareholders->pluck('id')->diff($list->pluck('id'));
            $bid->principal->load('shareholders');

            /** @var Shareholder $shareholder */
            foreach ($bid->principal->shareholders as $shareholder) {
                if ($shareholderIdsToDelete->contains($shareholder->id)) {
                    $shareholder->unit()->delete();
                    $shareholder->delete();
                }
            }
        }

        return $this;
    }

    /**
     * @return $this
     */
    protected function spreadBeneficiaries(): DataSpreader
    {
        $sourceBeneficiaries = $this->bid->principal->beneficiaries;

        /** @var \App\Models\Bid $bid */
        foreach ($this->filteredBids as $bid) {
            $list = new Collection();

            $currentBeneficiaries = $bid->principal->beneficiaries;

            /** @var \App\Models\Person $sourceBeneficiary */
            foreach ($sourceBeneficiaries as $sourceBeneficiary) {
                if (empty($sourceBeneficiary->inn)) {
                    continue;
                }
                $data = collect($sourceBeneficiary->toArray())
                    ->forget(['id'])
                    ->toArray();

                $isNewPerson = false;

                /** @var Person $person */
                $person = $currentBeneficiaries->first(function (Person $person) use ($sourceBeneficiary) {
                    return $person->inn === $sourceBeneficiary->inn;
                });

                if ($person === null) {
                    $person = new Person();
                    $isNewPerson = true;
                    $data['type'] = PersonTypeEnum::BENEFICIARY;
                }

                $person->fill($data);
                $person->save();

                if ($isNewPerson) {
                    $entityPerson = new EntityPerson();
                    $entityPerson->entity_id = $bid->principal->id;
                    $entityPerson->person_id = $person->id;
                    $entityPerson->save();
                }

                $list->push($person);
            }

            $personIdsToDelete = $currentBeneficiaries->pluck('id')->diff($list->pluck('id'));

            EntityPerson::query()
                ->whereIn('person_id', $personIdsToDelete)
                ->delete();

            Person::query()
                ->whereIn('id', $personIdsToDelete)
                ->delete();
        }
        return $this;
    }

    /**
     * @return $this
     */
    protected function spreadDirectorAndSigner(): DataSpreader
    {
        $sourceDirector = $this->bid->principal->director;
        $sourceSigner = $this->bid->principal->signer;

        if (empty($sourceDirector)) {
            return $this;
        }

        /** @var \App\Models\Bid $bid */
        foreach ($this->filteredBids as $bid) {
            $targetDirector = $bid->principal->director;

            # Заполнение директора
            $data = collect($sourceDirector->toArray())
                ->forget(['id'])
                ->toArray();

            if (!$targetDirector) {
                $data['type'] = PersonTypeEnum::DIRECTOR;
                $bid->principal->persons()->create($data);
            } else {
                $targetDirector->update($data);
            }

            if ($sourceSigner === null) {
                continue;
            }

            $data = collect($sourceSigner->toArray())
                ->forget(['id'])
                ->toArray();

            if (!$bid->principal->signer) {
                $data['type'] = PersonTypeEnum::SIGNER;
                $bid->principal->persons()->create($data);
            } else {
                $bid->principal->signer->update($data);
            }
        }

        return $this;
    }

    /**
     * @return $this
     */
    protected function spreadFinancialData(): DataSpreader
    {
        $sourceFinancialData = $this->bid->principal->financialDatas;

        /** @var \App\Models\Bid $bid */
        foreach ($this->filteredBids as $bid) {
            /** @var \App\Models\FinancialData $sourceBalances */
            foreach ($sourceFinancialData as $sourceBalances) {
                $data = collect($sourceBalances->toArray())
                    ->forget(['id', 'entity_id'])
                    ->toArray();

                $finData = $bid->principal->financialDatas()
                    ->firstOrNew(['year' => $sourceBalances->year, 'quarter' => $sourceBalances->quarter]);

                $finData->fill($data)->save();
            }
        }
        return $this;
    }

    /**
     * @return $this
     */
    public function spreadClientDocuments(): DataSpreader
    {
        /** @var Document $document */
        foreach ($this->bid->clientDocuments as $document) {
            $this->spreadDocument($document);
        }
        return $this;
    }

    /**
     * @param \App\Models\Document $sourceDocument
     *
     * @return $this
     */
    public function spreadDocument(Document $sourceDocument): DataSpreader
    {
        /** @var \App\Models\Bid $bid */
        foreach ($this->filteredBids as $bid) {
            $sourceDocument->copyToBid($bid);
        }
        return $this;
    }

    /**
     * @return $this
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function spreadCustomer(): DataSpreader
    {
        if (!$this->bid->canHaveCustomer()) {
            return $this;
        }

        # Копировать информацию по заказчику можно только в дочерине заявки от мастер заявки
        if (!$this->bid->is_multi_bank_master_bid) {
            return $this;
        }

        $sourceData = collect($this->bid->customer->toArray())
            ->forget(['id'])
            ->toArray();

        /** @var \App\Models\Bid $bid */
        foreach ($this->filteredBids as $bid) {
            $bid->customer->update($sourceData);
        }

        return $this;
    }

    /**
     * @return void
     */
    protected function applyFilter(): void
    {
        $this->filteredBids = $this->bidList
            ->filter(fn(Bid $bid) => in_array($bid->status, $this->spreadStatuses));
    }

}
