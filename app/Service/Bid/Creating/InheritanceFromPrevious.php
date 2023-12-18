<?php

namespace App\Service\Bid\Creating;

use App\Enums\AnketaSourceEnum;
use App\Enums\BidStatusEnum;
use App\Enums\PersonTypeEnum;
use App\Models\Bids\Bid;
use App\Models\Entity\EntityLicense;
use App\Models\Entity\EntityPerson;
use App\Models\JSONStructures\Shareholder\Share;
use App\Models\Entity\Person;
use App\Models\Entity\Shareholder;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Bid\PackageOfDocuments\Questionnaire\QuestionnairePackage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Class InheritanceFromPrevious
 * Наследование данных из предыдущей заявки.
 *
 * @package App\Service\MyRequest
 */
class InheritanceFromPrevious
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
     * Предыдущая заявка (откуда наследуем).
     *
     * @var ?\App\Models\Bid
     */
    protected ?Bid $sourceBid = null;

    /**
     * InheritanceFromPrevious constructor.
     *
     * @param Bid $bid
     */
    public function __construct(
        /** @var Bid $bid Текущая заявка (обновляемая) */
        protected Bid $bid
    ) {
    }

    /**
     * Получить предыдущую подходящую заявку по клиенту
     *
     * @return ?Bid
     */
    public function findSuitableBid(): ?Bid
    {
        foreach($this->buildQueries() as $query) {
            $bid = $this->findSuitableBidByQuery($query);
            if ($bid !== null) {
                return $bid;
            }
        }

        return null;
    }

    /**
     * @return array<Builder>
     */
    private function buildQueries(): array
    {
        $queries = [];

        # Порядок запросов важен. Тк в приоритете будет подобрана первая попавшая под критерий заявки
        if ($this->bid->multi_bank_parent_id !== null) {
            # Для дочерних заявок сначала ищем подходящие заявки в рамках текущего банка
            $queries[] = $this->buildHollowQuery()->where('bids.bank_slug', $this->bid->bank_slug);
        }
        $queries[] = $this->buildHollowQuery();

        return $queries;
    }

    private function findSuitableBidByQuery(Builder $hollowQuery): ?Bid
    {
        $criteriaList = $this->getCriteriaList();

        foreach ($criteriaList as $criteriaName => $closure) {
            /** @var Builder $query */
            $query = $closure($hollowQuery);
            /** @var Bid $bid */
            $bid = $query->first();
            if ($bid === null) {
                continue;
            }
            Log::info(sprintf(
                'Заявка %d. Найдена заявка для наследования: %d. В статусе %d. По критерию: %s',
                $this->bid->id, $bid->id, $bid->status, $criteriaName
            ));
            return $bid;
        }

        return null;
    }

    private function buildHollowQuery() : Builder
    {
        $hollowQuery = Bid::query()
            ->select(['bids.*'])
            ->join('entities', 'entities.id', '=', 'bids.principal_id')
            ->where('entities.inn', $this->bid->principal->inn)
            ->where('bids.id', '!=', $this->bid->id)
            ->where('bids.user_id', $this->bid->user_id)
            ->where('bids.is_multi_bank_master_bid', false)
            ->orderBy('bids.id', 'DESC');

        if ($this->bid->isMultiBid()) {
            $hollowQuery->whereNotIn('bids.id', $this->bid->attachedBids->pluck('id'));
        }
        if ($this->bid->is_multi_bank_master_bid) {
            $hollowQuery->whereNotIn('bids.id', $this->bid->multiBankChildBids->pluck('id'));
        }
        if ($this->bid->multi_bank_parent_id !== null) {
            $hollowQuery->where('bids.id', '!=', $this->bid->multi_bank_parent_id);
        }

        return $hollowQuery;
    }

    /**
     * Список критериев на поиск подходящей заявки в порядке важности
     *
     * @return \Closure[]
     */
    protected function getCriteriaList(): array
    {
        return [
            // Последнюю заявка в статусах Ожидает подписания, Выдана
            'CRITERIA_01' => function (Builder $sourceQuery) {
                $query = clone $sourceQuery;
                return $query->whereIn('bids.status', [
                    BidStatusEnum::WAITING_SIGNING, BidStatusEnum::RELEASED,
                ]);
            },
            // Последняя заявка в статусе Принята
            'CRITERIA_02' => function (Builder $sourceQuery) {
                $query = clone $sourceQuery;
                return $query->where('bids.status', BidStatusEnum::PROPOSAL_ACCEPTED);
            },
            // Последняя заявка без признака Авто в любом из статусов: Подготовка, Согласование, Предложен проект
            'CRITERIA_03' => function (Builder $sourceQuery) {
                $query = clone $sourceQuery;
                return $query->where(function (Builder $query) {
                    $query->where('auto_offer', false);
                    $query->whereIn('bids.status', [
                        BidStatusEnum::PROPOSAL_PREPARATION,
                        BidStatusEnum::PROPOSAL_SENT,
                        BidStatusEnum::MATCHING,
                    ]);
                });
            },
            // Последняя заявка в статусах Направлена, Рассмотрение, Доработка
            'CRITERIA_04' => function (Builder $sourceQuery) {
                $query = clone $sourceQuery;
                return $query->whereIn('bids.status', [
                    BidStatusEnum::PASSED_TO_BANK,
                    BidStatusEnum::REVIEW,
                    BidStatusEnum::RETURNED_TO_REWORK,
                ]);
            },
            // Последняя заявка с признаком Авто в статусе Одобрено либо Предложен проект
            'CRITERIA_05' => function (Builder $sourceQuery) {
                $query = clone $sourceQuery;
                return $query->where(function (Builder $query) {
                    $query->where('auto_offer', true);
                    $query->whereIn('bids.status', [
                        BidStatusEnum::PROPOSAL_SENT,
                        BidStatusEnum::MATCHING,
                    ]);
                });
            },
            // Последняя заявка в статусе Истекла
            'CRITERIA_06' => function (Builder $sourceQuery) {
                $query = clone $sourceQuery;
                return $query->where('bids.status', BidStatusEnum::CLOSED);
            },
            // Последняя заявка в статусе Отказ
            'CRITERIA_07' => function (Builder $sourceQuery) {
                $query = clone $sourceQuery;
                return $query->where('bids.status', BidStatusEnum::BANK_DECLINED);
            },
            // Последняя заявка в статусе Черновик
            'CRITERIA_08' => function (Builder $sourceQuery) {
                $query = clone $sourceQuery;
                return $query->where('bids.status', BidStatusEnum::DRAFT);
            },
        ];
    }

    /**
     * @param Bid $bid
     *
     * @return \App\Service\Bid\Creating\InheritanceFromPrevious
     */
    public function from(Bid $bid): self
    {
        $this->sourceBid = $bid;
        return $this;
    }

    /**
     * @return null|\App\Models\Bid
     */
    public function getSourceBid(): ?Bid
    {
        if ($this->sourceBid === null) {
            $this->sourceBid = $this->findSuitableBid();
        }
        return $this->sourceBid;
    }

    /**
     * @return void
     *
     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     * @throws \Psr\SimpleCache\InvalidArgumentException
     * @throws \Exception
     * @throws \Throwable
     */
    public function fill(): void
    {
        $sourceBid = $this->getSourceBid();

        if ($sourceBid === null) {
            return;
        }

        Log::debug('Заявка ' . $this->bid->id . '. Начинаем наследование из заявки ' . $this->sourceBid->id);

        try {
            DB::beginTransaction();

            $this->fillEntity();
            $this->fillDirector();
            // $this->fillDocuments();
            $this->fillFinancialData();
            # Важно чтобы заполнение бенефициаров всегда следовало после заполнения директора.
            # Тк ФИО бенефициара будет копироваться из директора, если их ИНН равны
            $this->fillBeneficiary();
            $this->fillShareholders();
            $this->fillPrincipalLicenses();

            $this->bid->inherited_from_bid = $this->sourceBid->id;
            $this->bid->save();

            DB::commit();

            Log::debug('Наследование данных в заявку ' . $this->bid->id . ' из заявки ' . $this->sourceBid->id . ' завершено');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new \Exception('Ошибка при наследовании в заявку ' . $this->bid->id . ': ' . $e->getMessage(), 0, $e);
        }

    }

    /**
     * Подтягивание фин. данных из предыдущей заявки
     *
     * @return void
     */
    public function fillFinancialData(): void
    {
        $sourceFinancialData = $this->sourceBid->principal->financialDatas;

        $dataList = [];

        /** @var \App\Models\FinancialData $sourceBalances */
        foreach ($sourceFinancialData as $sourceBalances) {
            $data = collect($sourceBalances->toArray())
                ->forget(['id', 'entity_id'])
                ->toArray();

            $finData = $this->bid->principal->financialDatas()
                ->firstOrNew(['year' => $sourceBalances->year, 'quarter' => $sourceBalances->quarter]);

            $finData->fill($data)->save();

            $dataList[] = $data;
        }

        Log::debug(
            'Наследование в заявку ' . $this->bid->id . '. Данные по балансам с заявки: ' . $this->sourceBid->id,
            $dataList
        );
    }

    /**
     * Заполняем Entity даными из последней заявки.
     */
    protected function fillEntity(): void
    {
        $fieldsToForget = ['id', 'ogrn', 'affiliates', 'director', 'signer'];

        // для принципала юрика оставляем юридический адрес из контура
        if (!$this->bid->principal->isIp()) {
            $fieldsToForget[] = 'legal_address';
        }

        $data = collect($this->sourceBid->principal->toArray())
            ->forget($fieldsToForget)
            ->toArray();

        Log::debug(
            'Наследование в заявку ' . $this->bid->id . '. Данные по принципалу с заявки: ' . $this->sourceBid->id,
            $data
        );

        $this->bid->principal->update($data);
    }

    /**
     * Создаем у текущей заявки ЕИО из последней заявки.
     *
     * @retrun array
     */
    public function fillDirector(): void
    {
        $sourceDirector = $this->sourceBid->principal->director;
        $this->bid->principal->load('director');
        $targetDirector = $this->bid->principal->director;

        if (empty($sourceDirector)) {
            return;
        }

        Log::debug(
            'Наследование в заявку ' . $this->bid->id . '. Данные по директору с заявки: ' . $this->sourceBid->id,
            [
                'principal' => $this->sourceBid->principal->toArray(),
                '$sourceDirector' => $sourceDirector->toArray()
            ]
        );

        # Заполнение директора
        $data = collect($sourceDirector->toArray())
            ->forget(['id'])
            ->toArray();

        // заполняем адреса
        $data = $this->fillAddresses($data, 'individual');

        if (!$targetDirector) {
            Log::debug($this->bid->id . ' Создаем нового директора ' . ($data['id'] ?? null));
            $data['type'] = PersonTypeEnum::DIRECTOR;
            $this->bid->principal->persons()->create($data);
        } else {
            Log::debug($this->bid->id. ' Обновляем текущего директора ' . ($data['id'] ?? null));
            $targetDirector->update($data);
        }

        # Заполнение подписанта
        $sourceSigner = $this->sourceBid->principal->load('signer')->signer;
        if ($sourceSigner === null) {
            return;
        }

        $data = collect($sourceSigner->toArray())
            ->forget(['id'])
            ->toArray();

        // заполняем адреса
        $data = $this->fillAddresses($data, 'individual');

        Log::debug(
            'Наследование в заявку ' . $this->bid->id . '. Данные по подписанту с заявки: ' . $this->sourceBid->id,
            $data
        );

        if (!$this->bid->principal->signer) {
            $data['type'] = PersonTypeEnum::SIGNER;
            $this->bid->principal->persons()->create($data);
        } else {
            $this->bid->principal->signer->update($data);
        }
    }

    /**
     * Заполняет адреса при наследовании
     *
     * @param array  $data
     * @param string $type - 'individual','person'
     *
     * @return array
     */
    private function fillAddresses(array $data, string $type): array
    {
        if ($type === 'individual') {
            // копируем адрес адрес регистрации в фактический адрес, если его нет
            if ($data['address']['strOrigin'] && !$data['real_address']['strOrigin']) {
                $data['real_address'] = $data['address'];
                $data['is_real_address_equals_address'] = true;
            }
        }

        if ($type === 'legal') {
            // копируем юридический адрес в фактический адрес, если его нет
            if ($data['legal_address']['strOrigin'] && !$data['real_address']['strOrigin']) {
                $data['real_address'] = $data['legal_address'];
                $data['is_real_address_equals_legal'] = true;
            }
            // копируем юридический адрес в почтовый адрес, если его нет
            if ($data['legal_address']['strOrigin'] && !$data['post_address']['strOrigin']) {
                $data['post_address'] = $data['legal_address'];
            }
        }

        return $data;
    }

    /**
     * Создаем у текущей заявки бенефициаров из последней заявки.
     *
     * @return void
     */
    public function fillBeneficiary(): void
    {
        $list = new Collection();

        $sourceBeneficiaries = $this->sourceBid->principal->beneficiaries;
        $this->bid->principal->load('beneficiaries');
        $currentBeneficiaries = $this->bid->principal->beneficiaries;

        if ($sourceBeneficiaries->isEmpty()) {
            return;
        }

        $beneficiariesData = [];

        /** @var \App\Models\Entity\Person $sourceBeneficiary */
        foreach ($sourceBeneficiaries as $sourceBeneficiary) {
            if (empty($sourceBeneficiary->inn)) {
                continue;
            }
            $data = collect($sourceBeneficiary->toArray())
                ->forget(['id'])
                ->toArray();

            // заполняем адреса
            $data = $this->fillAddresses($data, 'individual');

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
                $entityPerson->entity_id = $this->bid->principal->id;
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
            'Наследование в заявку ' . $this->bid->id . '. Данные по бенефициарам с заявки: ' . $this->sourceBid->id,
            $beneficiariesData
        );
    }

    /**
     * Создаем у текущей заявки акционеров из последней заявки.
     *
     * @return void
     * @throws \Exception
     */
    public function fillShareholders(): void
    {
        $list = new Collection();

        $sourceShareholders = $this->sourceBid->principal->shareholders->load('unit');
        $this->bid->principal->load('shareholders');
        $currentShareholders = $this->bid->principal->shareholders->load('unit');

        $shareholdersData = collect([]);

        /** @var Shareholder $sourceShareholder */
        foreach ($sourceShareholders as $sourceShareholder) {
            if (empty($sourceShareholder->unit->inn)) {
                continue;
            }

            if (
                $shareholdersData->contains(function (array $shareholder) use ($sourceShareholder) {
                    return $shareholder['inn'] === $sourceShareholder->unit->inn;
                })
            ) {
                continue;
            }

            $holderType = get_class($sourceShareholder->unit);
            $data = collect($sourceShareholder->unit->toArray())
                ->forget(['id'])
                ->toArray();

            $data = $this->fillAddresses($data, $sourceShareholder->isPerson() ? 'individual' : 'legal');

            /** @var Shareholder $holder */
            $holder = $currentShareholders->first(function (Shareholder $holder) use ($sourceShareholder) {
                    return $holder->unit->inn === $sourceShareholder->unit->inn;
            }) ?? new Shareholder(['entity_id' => $this->bid->principal_id, 'shareholder_type' => $holderType]);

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
        $this->bid->principal->load('shareholders');

        /** @var Shareholder $shareholder */
        foreach ($this->bid->principal->shareholders as $shareholder) {
            if ($shareholderIdsToDelete->contains($shareholder->id)) {
                $shareholder->unit()->delete();
                $shareholder->delete();
            }
        }

        Log::debug(
            'Наследование в заявку ' . $this->bid->id . '. Данные по акционерам с заявки: ' . $this->sourceBid->id,
            $shareholdersData->toArray()
        );
    }

//    /**
//     * Создаем у текущей заявки данные из RequestData последней заявки.
//     *
//     * @return array
//     * @throws \App\Source\PartnerIntegration\YoRobot\Exception\AuthException
//     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
//     */
//    public function fillDocuments(): array
//    {
//        if ($this->sourceBid === null) {
//            return [];
//        }
//        $sourcePackage = (new QuestionnairePackage($this->sourceBid))->getSingleCollection()->checkLoad();
//        $currentPackage = (new QuestionnairePackage($this->bid))->getSingleCollection();
//
//        Log::debug(
//            sprintf('Заявка %d. Наследование документов из заявки %d', $this->bid->id, $this->sourceBid->id) . PHP_EOL,
//            ['source' => $sourcePackage->toArray(), 'current' => $currentPackage->toArray()]
//        );
//
//        $targetFolder = 'bids/' . $this->bid->id . '/client';
//        $disk = Storage::disk('local');
//        $disk->makeDirectory($targetFolder);
//
//        $inheritedList = new Collection();
//
//        /** @var \App\Service\PackageOfDocuments\Document $packageDocument */
//        foreach ($sourcePackage as $packageDocument) {
//            if (!$this->shouldInheritDocument($packageDocument)) {
//                continue;
//            }
//            if (!$packageDocument->uploaded) {
//                continue;
//            }
//            if (!$currentPackage->hasDocument($packageDocument->name)) {
//                continue;
//            }
//
//            $targetPath = $targetFolder . '/' . $packageDocument->fileName . '.' . $packageDocument->extension;
//            $disk->put($targetPath, $disk->get($packageDocument->path));
//
//            $this->bid->document($packageDocument->name)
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
//            'Наследование в заявку ' . $this->bid->id . '. Список унаследованных документов с заявки: ' . $this->sourceBid->id,
//            $inheritedList->toArray()
//        );
//
//        return $inheritedList->toArray();
//    }

    /**
     * @return void
     */
    public function fillPrincipalLicenses(): void
    {
        $list = new Collection();

        $sourceLicenses = $this->sourceBid->principal->licenseList;
        $currentLicenses = $this->bid->principal->licenseList;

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
                $currentLicense = $this->bid->principal->licenseList()->create($licenseData->toArray());
            } else {
                $currentLicense->fill($licenseData->toArray())->save();
            }

            $list->push($currentLicense);
        }

        $idsToDelete = $currentLicenses->pluck('id')->diff($list->pluck('id'));
        $this->bid->principal->licenseList()->whereIn('id', $idsToDelete)->delete();

        Log::debug(
            'Наследование в заявку ' . $this->bid->id . '. Данные по лицензиям с заявки: ' . $this->sourceBid->id,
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
     * @param \App\Service\PackageOfDocuments\Document $document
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
