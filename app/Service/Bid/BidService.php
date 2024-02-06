<?php

declare(strict_types=1);

namespace App\Service\Bid;

use App\Enums\BidProcessingStatusEnum;
use App\Events\BidCreateEvent;
use App\Models\Bids\Bid;
use App\Service\Bid\DataSpread\DataSpreader;
use App\Service\Bid\Documents\BidDocumentService;
use App\Service\Bid\Updating\QuestionnaireBidUpdater;
use App\Service\Commission\CommissionCalculateService;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Bids\Commission;
use App\Models\Bids\ExtendedBid;
use App\Enums\BidTagsEnum;
use App\Enums\BidStatusEnum;
use App\Enums\EntityTypeEnum;
use App\Enums\ContractTypeEnum;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Support\Facades\Log;
use App\Service\Entity\EntityService;
use ClassTransformer\ClassTransformer;
use App\Service\Bid\DTO\Create\BidDTO;
use App\Service\Entity\DTO\CreateEntity;
use App\Service\Bid\DTO\Base\BidSmallDTO;
use Modules\BidLogger\BidLog;

/**
 * Class BidService
 *
 * @package App\Service\Bid
 */
class BidService
{
    /**
     * Создание заявки на основе входных данных
     *
     * @param BidDTO $dto
     * @param User   $user
     *
     * @return Bid
     * @throws ClassNotFoundException
     */
    public function create(BidDTO $dto, User $user): Bid
    {
        if (empty($dto->multibidType)) {
            return $this->createBid($dto, $user);
        }

        return $this->createMultiBids($dto, $user);
    }

    /**
     * Создание групповой заявки
     *
     * @param BidDTO $dto
     * @param User   $user
     *
     * @return array<Bid>
     * @throws ClassNotFoundException
     */
    public function createMultiBids(BidDTO $dto, User $user): array
    {
        $bids = [];
        $multiBidGroupId = (Bid::max('group_id') ?? 1) + 1;
        foreach ($dto->customers as $customer) {
            $dto->customer = $customer;
            $dto->dateOutput = $customer->dateOutput;
            $dto->dateFinish = $customer->dateFinish;
            $bids[] = $this->createBid($dto, $user, $multiBidGroupId);
        }
        return $bids[0];
    }

    /**
     * Создание заявки
     *
     * @param BidDTO   $bidDTO
     * @param User     $user
     * @param int|null $groupId
     *
     * @return Bid
     * @throws ClassNotFoundException
     */
    public function createBid(BidDTO $bidDTO, User $user, ?int $groupId = null): Bid
    {
        $bid = new Bid();

        $bid->user()->associate($user);
        $principalData = ClassTransformer::transform(CreateEntity::class, $bidDTO->entity);
        $principalData->type = EntityTypeEnum::TYPE_PRINCIPAL()->getValue();
        $principalEntity = (new EntityService())->create($principalData);
        $bid->principal()->associate($principalEntity);

        $smallDTO = ClassTransformer::transform(
            BidSmallDTO::class,
            [
                'contractType' => $bidDTO->contractType,
                'bidType' => $bidDTO->bgType,
            ]
        );

        if ($this->bidCanHaveCustomer($smallDTO->contractType, $smallDTO->bidType)) {
            $customerData = ClassTransformer::transform(CreateEntity::class, $bidDTO->customer);
            $customerData->type = EntityTypeEnum::TYPE_CUSTOMER()->getValue();
            $customerEntity = (new EntityService())->create($customerData);
            $bid->customer()->associate($customerEntity);
        }

        $bid->status = BidStatusEnum::NOT_COMPLETED()->getValue();
        $bid->external_id = 0;
        $bid->active_at = now();
        $bid->number_request = '';
        $bid->bidding_law = $bidDTO->biddingLaw;
        $bid->bg_type = $bidDTO->bgType;
        $bid->contract_type = $bidDTO->contractType;
        $bid->date_issue = $bidDTO->dateOutput;
        $bid->date_finish = $bidDTO->dateFinish;
        $bid->source = $bidDTO->source;
        $bid->bank_slug = $bidDTO->bankSlug;
        $bid->exec_sum = $bidDTO->execSum ?? $bidDTO->customer->execSum;

        if ($groupId !== null) {
            $bid->group_id = $groupId;
            $bid->group_type = $bidDTO->multibidType;
        }

        $date_issue = Carbon::now();
        $bid->bg_days = $date_issue->startOfDay()->diffInDays($bidDTO->dateFinish) + 1;
        $bid->multi_bank_parent_id = $bidDTO->multiBankParentId;
        $bid->processing_status = BidProcessingStatusEnum::FILLING();

        if ($bidDTO->multiBankGroup !== null) {
            $bid->misc->multibank_group = $bidDTO->multiBankGroup;
            $bid->applyTag(BidTagsEnum::MULTI_BANK());
        }

        $bid->save();
        $bid->refresh();
        BidLog::log($bid->id, 'Заявка создана');

        $this->createExtendedBid($bidDTO, $bid);
        $commission = (new CommissionCalculateService($bid->exec_sum, $bid->bg_days))->calculate()->getCommission();
        $commission->bid()->associate($bid);
        $commission->save();

        $bid->number_request = $bidDTO->guaranteeNum ?? NumberRequest::forId($bid->number)->toDefault();

        $bid->save();

        event(new BidCreateEvent($bid));

        // Создаем документы для заявки
        (new BidDocumentService($bid))->createDocuments();

        return $bid;
    }

    /**
     * @param BidDTO $bidDTO
     * @param Bid $bid
     *
     * @return ExtendedBid
     */
    public function createExtendedBid(BidDTO $bidDTO, Bid $bid): ExtendedBid
    {
        $extendedBid = new ExtendedBid();
        $extendedBid->avans = $bidDTO->avans;
        $extendedBid->exec_sum = $bidDTO->execSum ?? $bidDTO->customer->execSum;
        $extendedBid->purchase = $bidDTO->purchase ?? null;
        $extendedBid->purchase_code = $bidDTO->purchaseCode ?? null;
        $extendedBid->object = $bidDTO->object ?? null;
        $extendedBid->is_closed = $bidDTO->is_closed;
        $extendedBid->start_price = $bidDTO->startPrice ?? $bidDTO->customer->startPrice ?? 0.0;
        $extendedBid->final_price = $bidDTO->finalPrice ?? $bidDTO->customer->finalPrice ?? 0.0;
        $extendedBid->proposed_price = $extendedBid->final_price ? : $extendedBid->start_price;
        $extendedBid->leasing_object = $bidDTO->leasingObject;
        $extendedBid->leasing_purpose = $bidDTO->leasingPurpose;
        $extendedBid->is_oversupply = $bidDTO->isOversupply;
        $extendedBid->bid()->associate($bid);
        $extendedBid->save();

        return $extendedBid;
    }

    /**
     * @param Bid $bid
     * @param object $bidDTO
     *
     * @return Bid
     * @throws ClassNotFoundException
     */
    public function update(Bid $bid, object $bidDTO): Bid
    {
        $smallDTO = ClassTransformer::transform(
            BidSmallDTO::class,
            [
                'contractType' => $bidDTO->contractType,
                'bidType' => $bidDTO->bgType,
            ]
        );

        $bid->external_id = $bidDTO->id;
        $bid->status = $bidDTO->status;
        $bid->exec_sum = $bidDTO->execSum;
        $bid->number_request = $bidDTO->guaranteeNum;
        $bid->auto_offer = $bidDTO->autoOffer;
        $bid->reasons_refusal = $bidDTO->reasonsRefusal ?? null;
        $bid->bg_type = $bidDTO->bgType;
        $bid->bg_days = $bidDTO->commission->bgDays ?? $bid->bg_days;
        $bid->is_corporate = $bidDTO->isCorporate ?? false;
        $bid->source = $bidDTO->source ?? $bid->source;
        $bid->bank_slug = $bidDTO->bankSlug ?? $bid->bank_slug;
        $bid->save();

        $bid->extended->exec_sum = $bidDTO->execSum;
        $bid->extended->release_date = $bidDTO->releaseDate ?? $bid->extended->release_date;
        $bid->extended->verification_passed = $bidDTO->verificationPassed;
        $bid->extended->prof_signed = $bidDTO->profSigned;
        $bid->extended->payment_received = $bidDTO->paymentReceived;
        $bid->extended->auction_date = $bidDTO->auctionDate ?? null;
        $bid->extended->submission_end_date = $bidDTO->submissionEndDate ?? null;

        $bid->extended->save();

        $bid->principal->update((array)$bidDTO->entity);

        if ($this->bidCanHaveCustomer($smallDTO->contractType, $smallDTO->bidType) && !empty($bidDTO->customer)) {
            $bid->customer->update((array)$bidDTO->customer);
        }

        if ($bid->commission === null) {
            $bid->commission = new Commission();
            $bid->commission->bid()->associate($bid);
            $bid->commission->save();
        }

        $this->checkReleaseDate($bid);

        return $bid;
    }

    /**
     * @param Bid $bid
     *
     * @return void
     */
    private function checkReleaseDate(Bid $bid): void
    {
        if (!$bid->shouldHaveReleaseDate()) {
            return;
        }

        if ($bid->extended->release_date === null) {
            Log::error(
                'Отсутсвутет дата выдачи гарантии в заявке ' . $bid->id . '. ' .
                'Статус заявки: ' . $bid->status
            );
        }
    }

    /**
     * Может ли быть у заявки Заказчик (в зависимости от типа контракта и типа заявки)
     *
     * @param int      $contractType
     * @param int|null $bidType
     *
     * @return bool
     */
    public function bidCanHaveCustomer(int $contractType): bool
    {
        $contractType = ContractTypeEnum::from($contractType);

        if (
            $contractType->equals(ContractTypeEnum::CONTRACT_TYPE_CREDIT_FOR_FUNDS_REFILL())
            || $contractType->equals(ContractTypeEnum::CONTRACT_TYPE_LEASING())
            || $contractType->equals(ContractTypeEnum::CONTRACT_TYPE_CORPORATE_CREDIT())
            || $contractType->equals(ContractTypeEnum::CONTRACT_TYPE_CRAUD_CREDIT())
        ) {
            return false;
        }

        return true;
    }

    /**
     * @param Bid   $bid
     * @param array $data
     *
     * @return void
     * @throws \Throwable
     */
    public function updateFull(Bid $bid, array $data): void
    {
        $service = new QuestionnaireBidUpdater();
        $service->fullUpdate($bid, $data);

        if ($bid->is_multi_bank_master_bid) {
            (new DataSpreader($bid, $bid->multiBankChildBids))->spreadData();
        } elseif ($bid->isMultiBid()) {
            (new DataSpreader($bid, $bid->adjacentBids))->spreadData();
        }
    }
}
