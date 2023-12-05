<?php

namespace App\Service\Bid\Filling;

use App\Service\Bid\Creating\InheritanceFromPrevious;
use Carbon\Carbon;
use App\Models\Bids\Bid;
use App\Models\Entity\Person;
use App\Models\Entity\Entity;
use App\Enums\BidStatusEnum;
use App\Models\Entity\Shareholder;
use App\Service\Bid\DTO\SignerDto;
use App\Service\Bid\DTO\FullBidDto;
use App\Models\Entity\EntityLicense;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Facades\Log;
use App\Service\Bid\DTO\LicenseDto;
use App\Service\Bid\DTO\BalanceDto;
use App\Service\Bid\DTO\DirectorDto;
use App\Service\Bid\DTO\PrincipalDto;
use ClassTransformer\ClassTransformer;
use App\Service\Bid\DTO\BeneficiaryDto;
use Illuminate\Database\Eloquent\Builder;
use App\Service\Bid\DTO\PersonShareholderDto;
use App\Service\Bid\DTO\CompanyShareholderDto;
use App\Source\Kontur\DTO\CompanyEGRDetails\ShareDTO;

class PreviousFillingSource implements FillingSourceInterface
{
    /**
     * Предыдущая заявка (откуда наследуем).
     *
     * @var ?Bid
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
     * @return \App\Service\Bid\Filling\PreviousFillingSource
     */
    public function from(Bid $bid): self
    {
        $this->sourceBid = $bid;
        return $this;
    }

    /**
     * @return null|Bid
     */
    public function getSourceBid(): ?Bid
    {
        if ($this->sourceBid === null) {
            $this->sourceBid = $this->findSuitableBid();
        }
        return $this->sourceBid;
    }

    /**
     * Получить балансы
     *
     * @return array
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function getBalances(): array
    {
        $sourceFinancialData = $this->sourceBid->principal->financialDatas;

        $balances = [];

        /** @var \App\Models\Entity\FinancialData $sourceBalances */
        foreach ($sourceFinancialData as $sourceBalances) {
            $data = collect($sourceBalances->toArray())
                ->forget(['id', 'entity_id'])
                ->toArray();

            $balance = ClassTransformer::transform(BalanceDto::class, $data);

            $balances[] = $balance;
        }

        return $balances;
    }

    /**
     * Получаем принципала
     */
    private function getPrincipal(): PrincipalDto
    {
        $data = collect($this->sourceBid->principal->toArray())
            ->forget(['id', 'director', 'signer'])
            ->toArray();

        $data['number_employees'] = $data['number_employees_int'];

        return ClassTransformer::transform(PrincipalDto::class, $data);
    }


    /**
     * Получить директора
     *
     * @return null|\App\Service\Bid\DTO\DirectorDto
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    private function getDirector(): ?DirectorDto
    {
        $sourceDirector = $this->sourceBid->principal->director;
        $this->bid->principal->load('director');

        if (empty($sourceDirector)) {
            return null;
        }

        # Заполнение директора
        $directorData = collect($sourceDirector->toArray())
            ->forget(['id'])
            ->toArray();

        $share = new ShareDTO();
        $share->percentagePlain = $directorData['share'];
        $directorData['share'] = $share;


        $directorData['birth_date'] = $sourceDirector->birth_date ? Carbon::parse($directorData['birth_date']) : null;
        $directorData['document_date'] = $sourceDirector->document_date ? Carbon::parse($directorData['document_date']) : null;
        $directorData['document_expiration_date'] = $sourceDirector->document_expiration_date ? Carbon::parse($directorData['document_expiration_date']) : null;
        $directorData['eio_protocol_date'] = $sourceDirector->eio_protocol_date ? Carbon::parse($directorData['eio_protocol_date']) : null;
//dd(ClassTransformer::transform(DirectorDto::class, $directorData));
        return ClassTransformer::transform(DirectorDto::class, $directorData);
    }

    /**
     * Получить подписанта
     *
     * @return null|\App\Service\Bid\DTO\SignerDto
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    private function getSigner(): ?SignerDto
    {
        # Заполнение подписанта
        $sourceSigner = $this->sourceBid->principal->load('signer')->signer;

        if ($sourceSigner === null) {
            return null;
        }

        $signerData = collect($sourceSigner->toArray())
            ->forget(['id'])
            ->toArray();

        $share = new ShareDTO();
        $share->percentagePlain = $signerData['share'];
        $signerData['share'] = $share;

        $signerData['birth_date'] = $sourceSigner->birth_date ? Carbon::parse($signerData['birth_date']) : null;
        $signerData['document_date'] = $sourceSigner->document_date ? Carbon::parse($signerData['document_date']) : null;
        $signerData['document_expiration_date'] = $sourceSigner->document_expiration_date ? Carbon::parse($signerData['document_expiration_date']) : null;
        $signerData['eio_protocol_date'] = $sourceSigner->eio_protocol_date ? Carbon::parse($signerData['eio_protocol_date']) : null;

        $signer = ClassTransformer::transform(SignerDto::class, $signerData);

        return $signer;
    }

    /**
     * Получить бенефициаров
     *
     * @return array
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function getBeneficiaries(): array
    {
        $sourceBeneficiaries = $this->sourceBid->principal->beneficiaries;

        if ($sourceBeneficiaries->isEmpty()) {
            return [];
        }

        $beneficiaries = [];

        /** @var \App\Models\Entity\Person $sourceBeneficiary */
        foreach ($sourceBeneficiaries as $sourceBeneficiary) {
            if (empty($sourceBeneficiary->inn)) {
                continue;
            }

            $data = collect($sourceBeneficiary->toArray())
                ->forget(['id'])
                ->toArray();

            $share = new ShareDTO();
            $share->percentagePlain = $data['share'];
            $data['share'] = $share;

            $data['birth_date'] = $sourceBeneficiary->birth_date ? Carbon::parse($data['birth_date']) : null;
            $data['document_date'] = $sourceBeneficiary->document_date ? Carbon::parse($data['document_date']) : null;
            $data['document_expiration_date'] = $sourceBeneficiary->document_expiration_date ? Carbon::parse($data['document_expiration_date']) : null;
            $data['eio_protocol_date'] = $sourceBeneficiary->eio_protocol_date ? Carbon::parse($data['eio_protocol_date']) : null;

            $beneficiary = ClassTransformer::transform(BeneficiaryDto::class, $data);

            $beneficiaries[] = $beneficiary;
        }

        return $beneficiaries;
    }

    /**
     * Получаем учредителей физиков
     *
     * @return array
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function getPersonsShareholders(): array
    {
        $shareholders = [];

        $sourceShareholders = $this
            ->sourceBid
            ->principal
            ->shareholders
            ->where('shareholder_type', Person::class)
            ->load('unit');

        /** @var Shareholder $sourceShareholder */
        foreach ($sourceShareholders as $sourceShareholder) {
            if (empty($sourceShareholder->unit->inn)) {
                continue;
            }

            $data = collect($sourceShareholder->unit->toArray())
                ->forget(['id'])
                ->toArray();

            $data['is_resident'] = $sourceShareholder->is_resident;
            $share = new ShareDTO();
            $share->percentagePlain = $sourceShareholder->share->percentagePlain;
            $share->sum = $sourceShareholder->share->sum ?? 0.0;
            $share->percentageDenominator = !empty($sourceShareholder->share->percentageDenominator)
                ? intval($sourceShareholder->share->percentageDenominator) : null;
            $share->percentageNominator = !empty($sourceShareholder->share->percentageNominator)
                ? intval($sourceShareholder->share->percentageNominator) : null;
            $data['share'] = $share;

            $data['birth_date'] = $sourceShareholder->unit->birth_date ? Carbon::parse($data['birth_date']) : null;
            $data['document_date'] = $sourceShareholder->unit->document_date ? Carbon::parse($data['document_date']) : null;
            $data['document_expiration_date'] = $sourceShareholder->unit->document_expiration_date ? Carbon::parse($data['document_expiration_date']) : null;
            $data['eio_protocol_date'] = $sourceShareholder->unit->eio_protocol_date ? Carbon::parse($data['eio_protocol_date']) : null;

            $shareholder = ClassTransformer::transform(PersonShareholderDto::class, $data);

            $shareholders[] = $shareholder;
        }

        return $shareholders;
    }

    /**
     * Получаем учредителей юридических лиц
     *
     * @return array
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function getCompaniesShareholders(): array
    {
        $shareholders = [];

        $sourceShareholders = $this
            ->sourceBid
            ->principal
            ->shareholders
            ->where('shareholder_type', Entity::class)
            ->load('unit');

        /** @var Shareholder $sourceShareholder */
        foreach ($sourceShareholders as $sourceShareholder) {
            if (empty($sourceShareholder->unit->inn)) {
                continue;
            }

            $data = collect($sourceShareholder->unit->toArray())
                ->forget(['id'])
                ->toArray();

            $data['is_resident'] = $sourceShareholder->is_resident;
            $share = new ShareDTO();
            $share->percentagePlain = $sourceShareholder->share->percentagePlain;
            $share->sum = $sourceShareholder->share->sum ?? 0.0;
            $share->percentageDenominator = $sourceShareholder->share->percentageDenominator;
            $share->percentageNominator = $sourceShareholder->share->percentageNominator;
            $data['share'] = $share;

            $shareholder = ClassTransformer::transform(CompanyShareholderDto::class, $data);

            $shareholders[] = $shareholder;
        }

        return $shareholders;
    }

    /**
     * Получаем лицензии
     *
     * @return array
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function fillPrincipalLicenses(): array
    {
        $sourceLicenses = $this->sourceBid->principal->licenseList;

        $licences = [];

        /** @var EntityLicense $license */
        foreach ($sourceLicenses as $license) {
            $data = collect($license->toArray())
                ->forget(['id', 'entity_id', 'created_at', 'updated_at'])
                ->toArray();

            $license = ClassTransformer::transform(LicenseDto::class, $data);

            $licences[] = $license;
        }

        return $licences;
    }

    /**
     * @return null|\App\Service\Bid\DTO\FullBidDto
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function get(): ?FullBidDto
    {
        $sourceBid = $this->getSourceBid();
        if (!$sourceBid) {
            return null;
        }

        $principal = $this->getPrincipal();
        $director = $this->getDirector();
        $signer = $this->getSigner();
        $personShareholders = $this->getPersonsShareholders();
        $companiesShareholders = $this->getCompaniesShareholders();
        $beneficiaries = $this->getBeneficiaries();
        $licences = $this->fillPrincipalLicenses();
        $balances = $this->getBalances();

        $fullBidDto = new FullBidDto();
        $fullBidDto->principal = $principal;
        $fullBidDto->companiesShareholders = $companiesShareholders;
        $fullBidDto->personsShareholders = $personShareholders;
        $fullBidDto->director = $director;
        $fullBidDto->signer = $signer;
        $fullBidDto->beneficiaries = $beneficiaries;
        $fullBidDto->licences = $licences;
        $fullBidDto->balances = $balances;

        Log::debug(
            sprintf('Заявка %d. Завершили наследование данных из заявки %d', $this->bid->id, $this->sourceBid->id)
        );

        return $fullBidDto;
    }

    /**
     * должен возвращать список документов в любом формате(для логов)
     *
     * @param string[]|null $list - список имен документов
     * @return array
     * @throws AuthException
     * @throws FileNotFoundException
     */
    public function fillDocuments(?array $list = null): array
    {
        $inheritanceFromPrevious = (new InheritanceFromPrevious($this->bid));
        $inheritanceFromPrevious->getSourceBid();
        return $inheritanceFromPrevious->fillDocuments();
    }
}
