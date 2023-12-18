<?php

namespace App\Service\Bid\Creating;

use App\Enums\PersonTypeEnum;
use App\Models\Bids\Bid;
use App\Models\EntityLicense;
use App\Models\EntityPerson;
use App\Models\FinancialData;
use App\Models\JSONStructures\Shareholder\Share;
use App\Models\Person;
use App\Models\Shareholder;
use App\Service\PackageOfDocuments\Document;
use App\Service\PackageOfDocuments\DocumentsCollection;
use App\Service\PackageOfDocuments\Questionnaire\QuestionnairePackage;
use App\Source\PartnerIntegration\YoRobot\Exception\AuthException;
use Exception;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Psr\SimpleCache\InvalidArgumentException;
use RuntimeException;
use Throwable;

class InheritanceFromSpecificBid
{
    /**
     * Список документов, которые не участвуют в наследовании
     *
     * @var array
     */
    public static array $blackListedDocuments = [
        'doc_anketa',
    ];

    /**
     * Наследовать документы, только если они есть в пакете для targetBid
     *
     * @var bool
     */
    private bool $shouldRespectTargetDocumentPackage = true;

    /**
     * @param Bid $sourceBid
     * @param Bid $targetBid
     */
    public function __construct(
        protected Bid $sourceBid,
        protected Bid $targetBid,
    )
    {
        if ($this->sourceBid->id === $this->targetBid->id) {
            throw new RuntimeException(sprintf('Заявка %d. Попытка наследования из самой заявки в себя', $this->sourceBid->id));
        }
    }

    /**
     * @param bool $withPackageRespect - Наследовать документы, только если они есть в пакете для targetBid
     * @return $this
     */
    public function withPackageRespect(bool $withPackageRespect): self
    {
        $this->shouldRespectTargetDocumentPackage = $withPackageRespect;
        return $this;
    }

    /**
     * @return void
     *
     * @throws AuthException
     * @throws FileNotFoundException
     * @throws InvalidArgumentException
     * @throws Exception
     * @throws Throwable
     */
    public function fill(): void
    {
        Log::debug('Заявка ' . $this->targetBid->id . '. Начинаем наследование из заявки ' . $this->sourceBid->id);

        try {
            DB::beginTransaction();

            $this->fillExtended();
            $this->fillEntity();
            $this->fillDirector();
            // $this->fillDocuments();
            $this->fillFinancialData();
            $this->fillBeneficiaries();
            $this->fillShareholders();
            $this->fillPrincipalLicenses();

            DB::commit();

            Log::debug('Наследование данных в заявку ' . $this->targetBid->id . ' из заявки ' . $this->sourceBid->id . ' завершено');
        } catch (Throwable $e) {
            DB::rollBack();
            throw new Exception('Ошибка при наследовании в заявку ' . $this->targetBid->id . ': ' . $e->getMessage(), 0, $e);
        }

    }

    /**
     * @return void
     */
    public function fillExtended(): void
    {
        $data = collect($this->sourceBid->extended->toArray())
            ->forget(['id', 'bid_id'])
            ->toArray();

        $this->targetBid->extended->fill($data)->save();
    }

    /**
     * @return void
     */
    protected function fillEntity(): void
    {
        if (!$this->targetBid->principal()->exists()) {
            $principal = $this->targetBid->principal()->make();
        } else {
            $principal = $this->targetBid->principal;
        }

        $data = collect($this->sourceBid->principal->toArray())
            ->forget(['id'])
            ->toArray();

        Log::debug(
            'Наследование в заявку ' . $this->targetBid->id . '. Данные по принципалу с заявки: ' . $this->sourceBid->id . PHP_EOL,
            $data
        );

        $principal->fill($data)->save();
    }

    /**
     * @return void
     */
    public function fillFinancialData(): void
    {
        $sourceFinancialData = $this->sourceBid->principal->financialDatas;

        if ($sourceFinancialData->isEmpty()) {
            return;
        }

        if (!$this->targetBid->principal()->exists()) {
            $this->fillEntity();
        }

        $this->targetBid->load('principal');

        $dataList = [];

        /** @var FinancialData $sourceBalances */
        foreach ($sourceFinancialData as $sourceBalances) {
            $data = collect($sourceBalances->toArray())
                ->forget(['id', 'entity_id'])
                ->toArray();

            $finData = $this->targetBid->principal->financialDatas()
                ->firstOrNew(['year' => $sourceBalances->year, 'quarter' => $sourceBalances->quarter]);

            $finData->fill($data)->save();

            $dataList[] = $data;
        }

        Log::debug(
            'Наследование в заявку ' . $this->targetBid->id . '. Данные по балансам с заявки: ' . $this->sourceBid->id . PHP_EOL,
            $dataList
        );
    }

    /**
     * @return void
     */
    public function fillDirector(): void
    {
        $sourceDirector = $this->sourceBid->principal->director;
        if (empty($sourceDirector)) {
            return;
        }

        if (!$this->targetBid->principal()->exists()) {
            $this->fillEntity();
        }

        $this->targetBid->load('principal.director');
        $targetDirector = $this->targetBid->principal->director;

        Log::debug(
            'Наследование в заявку ' . $this->targetBid->id . '. Данные по директору с заявки: ' . $this->sourceBid->id . PHP_EOL,
            [
                'principal' => $this->sourceBid->principal->toArray(),
                '$sourceDirector' => $sourceDirector->toArray()
            ]
        );

        # Заполнение директора
        $data = collect($sourceDirector->toArray())
            ->forget(['id'])
            ->toArray();

        if (!$targetDirector) {
            $data['type'] = PersonTypeEnum::DIRECTOR;
            $this->targetBid->principal->persons()->create($data);
        } else {
            $targetDirector->update($data);
        }

        # Заполнение подписанта
        $sourceSigner = $this->sourceBid->principal->signer;
        if ($sourceSigner === null) {
            return;
        }

        $data = collect($sourceSigner->toArray())
            ->forget(['id'])
            ->toArray();

        Log::debug(
            'Наследование в заявку ' . $this->targetBid->id . '. Данные по подписанту с заявки: ' . $this->sourceBid->id . PHP_EOL,
            $data
        );

        if (!$this->targetBid->principal->signer) {
            $data['type'] = PersonTypeEnum::SIGNER;
            $this->targetBid->principal->persons()->create($data);
        } else {
            $this->targetBid->principal->signer->update($data);
        }
    }

    /**
     * @return void
     */
    public function fillBeneficiaries(): void
    {
        $list = new Collection();

        $sourceBeneficiaries = $this->sourceBid->principal->beneficiaries;
        if ($sourceBeneficiaries->isEmpty()) {
            return;
        }

        if (!$this->targetBid->principal()->exists()) {
            $this->fillEntity();
        }

        $this->targetBid->load('principal.beneficiaries');
        $currentBeneficiaries = $this->targetBid->principal->beneficiaries;

        $beneficiariesData = [];

        /** @var Person $sourceBeneficiary */
        foreach ($sourceBeneficiaries as $sourceBeneficiary) {
            if (empty($sourceBeneficiary->inn)) {
                continue;
            }
            $data = collect($sourceBeneficiary->toArray())
                ->forget(['id'])
                ->toArray();

            /** @var Person $person */
            $person = $currentBeneficiaries->first(function (Person $person) use ($sourceBeneficiary) {
                return $person->inn === $sourceBeneficiary->inn;
            });

            if ($person === null) {
                $person = new Person();
                $data['type'] = PersonTypeEnum::BENEFICIARY;
            }

            $beneficiariesData[] = $data;

            $person->fill($data);
            $person->save();

            if ($person->wasRecentlyCreated) {
                $entityPerson = new EntityPerson();
                $entityPerson->entity_id = $this->targetBid->principal->id;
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

        Log::debug(
            'Наследование в заявку ' . $this->targetBid->id . '. Данные по бенефициарам с заявки: ' . $this->sourceBid->id . PHP_EOL,
            $beneficiariesData
        );
    }

    /**
     * @return void
     * @throws Exception
     */
    public function fillShareholders(): void
    {
        $sourceShareholders = $this->sourceBid->principal->shareholders->load('unit');
        if ($sourceShareholders->isEmpty()) {
            return;
        }

        $list = new Collection();

        if (!$this->targetBid->principal()->exists()) {
            $this->fillEntity();
        }

        $this->targetBid->load('principal.shareholders');
        $currentShareholders = $this->targetBid->principal->shareholders->load('unit');

        $shareholdersData = collect([]);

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
            }) ?? new Shareholder(['entity_id' => $this->targetBid->principal_id, 'shareholder_type' => $holderType]);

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

            $shareholdersData->push($data);

            $unit->save();
            $holder->unit()->associate($unit);
            $holder->save();

            $list->push($holder);
        }

        $shareholderIdsToDelete = $currentShareholders->pluck('id')->diff($list->pluck('id'));
        $this->targetBid->principal->load('shareholders');

        /** @var Shareholder $shareholder */
        foreach ($this->targetBid->principal->shareholders as $shareholder) {
            if ($shareholderIdsToDelete->contains($shareholder->id)) {
                $shareholder->unit()->delete();
                $shareholder->delete();
            }
        }

        Log::debug(
            'Наследование в заявку ' . $this->targetBid->id . '. Данные по акционерам с заявки: ' . $this->sourceBid->id . PHP_EOL,
            $shareholdersData->toArray()
        );
    }

//    /**
//     * @return void
//     * @throws AuthException
//     */
//    public function fillDocuments(): void
//    {
//        $sourcePackage = (new QuestionnairePackage($this->sourceBid))->getSingleCollection()->checkLoad();
//
//        $currentPackage = new DocumentsCollection();
//        if ($this->shouldRespectTargetDocumentPackage) {
//            $currentPackage = (new QuestionnairePackage($this->targetBid))->getSingleCollection();
//        }
//
//        $targetFolder = 'bids/' . $this->targetBid->id . '/client';
//        $disk = Storage::disk('local');
//        $disk->makeDirectory($targetFolder);
//
//        $inheritedList = new Collection();
//
//        /** @var Document $packageDocument */
//        foreach ($sourcePackage as $packageDocument) {
//            if (!$this->shouldInheritDocument($packageDocument)) {
//                continue;
//            }
//            if (!$packageDocument->uploaded) {
//                continue;
//            }
//            if ($this->shouldRespectTargetDocumentPackage && !$currentPackage->hasDocument($packageDocument->name)) {
//                continue;
//            }
//
//            $targetPath = $targetFolder . '/' . $packageDocument->fileName . '.' . $packageDocument->extension;
//            $disk->put($targetPath, $disk->get($packageDocument->path));
//
//            $this->targetBid->document($packageDocument->name)
//                ->fill(
//                    [
//                        'name' => $packageDocument->name,
//                        'path' => $targetPath,
//                        'hash' => md5($disk->get($packageDocument->path)),
//                        'title' => $packageDocument->title,
//                    ]
//                )
//                ->save();
//
//            $inheritedList->push($packageDocument);
//        }
//
//        Log::debug(
//            'Наследование в заявку ' . $this->targetBid->id . '. Список унаследованных документов с заявки: ' . $this->sourceBid->id . PHP_EOL,
//            $inheritedList->toArray()
//        );
//    }

    /**
     * @return void
     */
    public function fillPrincipalLicenses(): void
    {
        $list = new Collection();

        $sourceLicenses = $this->sourceBid->principal->licenseList;
        if ($sourceLicenses->isEmpty()) {
            return;
        }

        if (!$this->targetBid->principal()->exists()) {
            $this->fillEntity();
        }

        $this->targetBid->load('principal.licenseList');
        $currentLicenses = $this->targetBid->principal->licenseList;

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
                $currentLicense = $this->targetBid->principal->licenseList()->create($licenseData->toArray());
            } else {
                $currentLicense->fill($licenseData->toArray())->save();
            }

            $list->push($currentLicense);
        }

        $idsToDelete = $currentLicenses->pluck('id')->diff($list->pluck('id'));
        $this->targetBid->principal->licenseList()->whereIn('id', $idsToDelete)->delete();

        Log::debug(
            'Наследование в заявку ' . $this->targetBid->id . '. Данные по лицензиям с заявки: ' . $this->sourceBid->id . PHP_EOL,
            $sourceLicenses->toArray()
        );
    }

    /**
     * @param string $documentName
     *
     * @return bool
     */
    public function isDocumentNameBlackListed(string $documentName): bool
    {
        return in_array($documentName, static::$blackListedDocuments);
    }

    /**
     * @param Document $document
     *
     * @return bool
     */
    public function shouldInheritDocument(Document $document): bool
    {
        if ($this->isDocumentNameBlackListed($document->name)) {
            return false;
        }
        return !$document->canBeGenerated;
    }

}
