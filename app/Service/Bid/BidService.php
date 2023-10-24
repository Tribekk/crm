<?php

declare(strict_types=1);

namespace App\Service\Bid;

use App\Enums\BidProcessingStatusEnum;
use App\Events\BidCreateEvent;
use App\Models\Bids\BidMeta;
use App\Models\Bids\Bid;
use Carbon\Carbon;
use App\Models\User;
use App\Helpers\Helper;
use App\Models\Bids\Commission;
use App\Models\Entity\EntityUser;
use App\Models\Bids\ExtendedBid;
use App\Enums\BidTagsEnum;
use App\Enums\BidTypeEnum;
use App\Enums\UserTypeEnum;
use App\Enums\BidStatusEnum;
use App\Enums\EntityTypeEnum;
use App\Enums\ContractTypeEnum;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Service\Entity\EntityService;
use ClassTransformer\ClassTransformer;
use App\Service\Bid\DTO\Create\BidDTO;
use Illuminate\Support\Facades\Storage;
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
     * @param BidDTO           $dto
     * @param \App\Models\User $user
     *
     * @return Bid>
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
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
     * @param \App\Service\Bid\DTO\Create\BidDTO $dto
     * @param \App\Models\User                   $user
     *
     * @return array<Bid>
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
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
     * @param BidDTO $bidDTO
     * @param User $user
     * @param null|int $multiBidGroupId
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
        //$bid->multibank_group = $bidDTO->multiBankGroup;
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
        $commission = new Commission();
        $commission->bid()->associate($bid);
        $commission->save();

        $bid->number_request = $bidDTO->guaranteeNum ?? NumberRequest::forId($bid->number)->toDefault();

        $bid->save();


        event(new BidCreateEvent($bid));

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

        /*if (isset($bidDTO->commission)) {
            $commissionDto = new UpdateCommissionDto();

            $commissionDto->finalCommission =  $bidDTO->commission->desiredCommission;
            $commissionDto->basicReward = $bidDTO->commission->rewardValue;
            $commissionDto->finalReward = $bidDTO->commission->finalReward;
            $commissionDto->excess = $bidDTO->commission->rewardExcess;
            $commissionDto->bankCommission = $bidDTO->commission->basicCommission;
            $commissionDto->integratorReward = $bidDTO->commission->integratorReward ?? null;
            $commissionDto->tariff = new TariffDto();
            $commissionDto->tariff->type = TariffTypeEnum::from($bidDTO->commission->tariffType);
            $commissionDto->tariff->value = $bidDTO->commission->tariffValue;

            $commissionDto->finalRewardPercent = (float)$bidDTO->commission->finalRewardPercent;
            $commissionDto->errors = (array)$bidDTO->commission->note;


            (new BidCommissionService($bid))->updateCommissionFromBank($commissionDto);
        }*/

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
     * @param \App\Service\Bid\DTO\Base\BidSmallDTO $dto
     *
     * @return bool
     */
    public function bidCanHaveCustomer(int $contractType, int $bidType = null): bool
    {
        $contractType = ContractTypeEnum::from($contractType);

        if (
            $contractType->equals(ContractTypeEnum::CONTRACT_TYPE_CREDIT_FOR_FUNDS_REFILL())
            || $contractType->equals(ContractTypeEnum::CONTRACT_TYPE_LEASING())
        ) {
            return false;
        }

        if ($contractType->equals(ContractTypeEnum::CONTRACT_TYPE_CORPORATE_CREDIT())) {
            return BidTypeEnum::from($dto->bidType)->equals(BidTypeEnum::CREDIT_FOR_CONTRACT());
        }

        return true;
    }

    /**
     * Путь до файлов сообщений
     *
     * @param int $bidId
     * @param int $messageId
     * @return string
     */
    public function getMessagesDirectory(int $bidId, int $messageId): string
    {
        return "bids/{$bidId}/messages/{$messageId}";
    }

    /**
     * @param int $bidId
     *
     * @return string
     */
    public function getClientDocumentsDirectory(int $bidId): string
    {
        return "bids/{$bidId}/client";
    }

    /**
     * @param int $bidId
     *
     * @return string
     */
    public function getBankDocumentsDirectory(int $bidId): string
    {
        return "bids/{$bidId}/bank";
    }

    /**
     * @param Bid $bid
     * @param array $data
     *
     * @return void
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

    /**
     * @throws \ReflectionException
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     */
    public function hasDraftDuplicates(Bid $bid): bool
    {
        $customer = $bid->customer;
        $principal = $bid->principal;

        $query = DB::table('bids')
            ->select('bids.id')
            ->join('entities', 'entities.id', '=', 'bids.principal_id')
            ->join('extended_bids', 'extended_bids.bid_id', '=', 'bids.id')
            ->where('bids.bg_type', '=', $bid->bg_type)
            ->where('entities.inn', '=', $principal->inn)
            ->where('bids.contract_type', '=', $bid->contract_type)
            ->where('bids.status', '=', BidStatusEnum::DRAFT)
            ->where('bids.id', '!=', $bid->id)
            ->where('bids.user_id', '!=', $bid->user_id);

        $contractType = ContractTypeEnum::from($bid->contract_type);

        if ($bid->canHaveCustomer()) {
            $query->join('entities as customers', 'customers.id', '=', 'bids.customer_id');
            $query->where('customers.inn', '=', $customer->inn);
            if ($contractType->equals(ContractTypeEnum::CONTRACT_TYPE_KG())) {
                $query->where('bids.exec_sum', '=', $bid->exec_sum);
                $query->where('bids.date_finish', '=', $bid->date_finish);
            } else {
                $query->where('extended_bids.purchase', '=', $bid->extended->purchase);
            }
        } else {
            $query->where('bids.exec_sum', '=', $bid->exec_sum);
        }

        $ids = $query->get()->pluck('id');

        if ($ids->isNotEmpty()) {
            Log::debug('Заявка ' . $bid->id . '. Найдены дубли', $ids->toArray());
            return true;
        }

        return false;
    }

    /**
     * Обновить временную метку активности заявки
     *
     * @param Bid         $bid
     * @param Carbon|null $date
     *
     * @return void
     */
    public function refreshActiveAt(Bid $bid, Carbon $date = null): void
    {
        try {
            if ($date === null) {
                $date = now();
            }

            Bid::query()->where('id', $bid->id)->update(['active_at' => $date]);
        } catch (\Throwable $e) {
            Log::error(
                'Заявка ' . $bid->id . '. Ошибка обновления временной метки активности заявки: ' . $e->getMessage(),
                ['e' => $e]
            );
        }
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     * @param object          $bidDTO
     *
     * @return \App\Models\Bids\Bid
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     */
    public function updateShort(Bid $bid, object $bidDTO): Bid
    {
        $bid->external_id = $bidDTO->id;
        $bid->status = $bidDTO->status;
        $bid->number_request = $bidDTO->guaranteeNum;
        $bid->auto_offer = $bidDTO->autoOffer;
        $bid->bg_type = $bidDTO->bgType;
        $bid->bg_days = $bidDTO->commission->bgDays ?? $bid->bg_days;
        $bid->is_corporate = $bidDTO->isCorporate ?? false;
        $bid->source = $bidDTO->source ?? $bid->source;
        $bid->bank_slug = $bidDTO->bankSlug ?? $bid->bank_slug;
        $bid->exec_sum = $bidDTO->execSum;
        $bid->save();

        $bid->extended->exec_sum = $bidDTO->execSum;
        $bid->extended->release_date = $bidDTO->releaseDate ?? $bid->extended->release_date;
        $bid->extended->verification_passed = $bidDTO->verificationPassed;
        $bid->extended->prof_signed = $bidDTO->profSigned;
        $bid->extended->payment_received = $bidDTO->paymentReceived;
        $bid->extended->auction_date = $bidDTO->auctionDate ?? null;
        $bid->extended->submission_end_date = $bidDTO->submissionEndDate ?? null;

        $bid->extended->save();

        return $bid;
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     * @param string          $documentName
     * @param string          $baseName
     * @param null|string     $content
     *
     * @return string
     */
    public function refreshDocument(Bid $bid, string $documentName, string $baseName, ?string $content = null): string
    {
        $packageService = new PackageService();

        $directory = $this->getClientDocumentsDirectory($bid->id);
        $location = $directory . '/' . $baseName;

        $document = $bid->document($documentName);

        $document->remove();
        $document->put($location, $content, $baseName);

        $document->title = $document->title ? : $packageService->findDocumentByName($bid, $documentName)->title ?? $documentName;
        $document->hash = md5($content);
        $document->original_file_name = $baseName;
        $document->path = $location;
        $document->unsign()->save();

        return $location;
    }

    /**
     *
     * @return bool
     */
    public function isReferral(Bid $bid): bool
    {
        return EntityUser::query()
            ->join('agent_entities', 'agent_entities.entity_id', '=', 'entity_users.entity_id')
            ->where('entity_users.user_id', '=', $bid->user_id)
            ->exists();
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return null|\App\Models\AgentUser
     */
    public function getReferralAgent(Bid $bid): ?AgentUser
    {
        /** @var AgentUser $agentUser */
        $agentUser = AgentUser::query()
            ->select(['agent_users.*'])
            ->join('agent_entities', 'agent_entities.agent_id', '=', 'agent_users.id')
            ->join('entity_users', 'entity_users.entity_id', '=', 'agent_entities.entity_id')
            ->where('entity_users.user_id', '=', $bid->user_id)
            ->first();

        return $agentUser;
    }

    /**
     * Поиск агента заявки.
     * Если заявка от суб-агента, то вернется родительский агент
     * Если заявка от прямого клиента, то вернется null
     * Если заявка от реферального клиента, то вернется агент, пригласивший клиента
     * В остальных случаях вернятся агент, который создал заявку
     *
     * @param \App\Models\Bids\Bid $bid
     *
     * @return null|\App\Models\AgentUser
     */
    public function getBidAgent(Bid $bid): ?AgentUser
    {
        $user = $bid->user;

        if ($user->isSubAgent()) {
            return $user->subAgent->parentAgent;
        }

        return $bid->user->agent ?? $this->getReferralAgent($bid) ?? null;
    }

    /**
     * @param \App\Models\Bids\Bid       $bid
     * @param \App\Models\AgentUser $agent
     *
     * @return void
     */
    public function setBidAgent(Bid $bid, AgentUser $agent): void
    {
        $bid->user_id = $agent->user_id;
        $bid->save();
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return void
     */
    public function handleInsuranceRequiredTag(Bid $bid): void
    {
        $tagService = new TagService();

        if ($tagService->bidFitsForTag($bid, BidTagsEnum::INSURANCE_REQUIRED())) {
            $bid->applyTag(BidTagsEnum::INSURANCE_REQUIRED())->save();
        } else {
            $bid->removeTag(BidTagsEnum::INSURANCE_REQUIRED())->save();
        }
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return void
     */
    public function handleDeclined10MlnTag(Bid $bid): void
    {
        $tagService = new TagService();

        if ($tagService->bidFitsForTag($bid, BidTagsEnum::DECLINED_OVER_10_MILLION())) {
            $bid->applyTag(BidTagsEnum::DECLINED_OVER_10_MILLION());
        } else {
            $bid->removeTag(BidTagsEnum::DECLINED_OVER_10_MILLION());
        }
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return bool
     * @throws AuthException
     */
    public function canRefreshAnketa(Bid $bid): bool
    {
        $status = BidStatusEnum::from($bid->status);
        if ($status->in([BidStatusEnum::DRAFT(), BidStatusEnum::RETURNED_TO_REWORK()])) {
            return true;
        }

        # На этапе согласования можно перегенерить анкету только в случае наличия на ней комментария от банка
        if ($status->equals(BidStatusEnum::PROPOSAL_SENT())) {
            return (new QuestionnairePackage($bid))->getDocumentByName('doc_anketa')->hasComment();
        }

        return false;
    }

    /**
     * Можно ли обновить с домена банка генерируемые документы анкеты
     *
     * @param \App\Models\Bids\Bid $bid
     *
     * @return bool
     * @throws AuthException
     */
    public function canRefreshGeneratableDocuments(Bid $bid): bool
    {
        $status = BidStatusEnum::from($bid->status);

        return $status->in([BidStatusEnum::DRAFT(), BidStatusEnum::RETURNED_TO_REWORK()]);
    }

    /**
     * Зафиксировать попытку изменить frame
     *
     * @param \App\Models\Bids\Bid $bid
     * @param string          $attribute
     * @param string          $value
     *
     * @return void
     */
    public function frameUpdate(Bid $bid, string $attribute, string $value)
    {
        $information = [
            'id' => $bid->id,
            'external_id' => $bid->external_id,
            'attribute' => $attribute,
            'value' => $value,
            'user_id' => Auth::user()->id,
            'user_email' => Auth::user()->email,
            'user_fio' => Auth::user()->fio,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            'http_ip' => $_SERVER['HTTP_CLIENT_IP'] ?? '',
            'httpx_ip' => $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '',
        ];
        Log::critical('Попытка изменить атрибут iframe', $information);
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return \App\Models\User
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \ReflectionException
     * @throws \Throwable
     */
    public function createUserForBidPrincipal(Bid $bid): User
    {
        if ($bid->principal->user !== null) {
            return $bid->principal->user;
        }

        try {
            DB::beginTransaction();
            $data = [
                'fio' => $bid->principal->contact_name ?? $bid->principal->short_name ?? '',
                'type' => UserTypeEnum::TYPE_ENTITY(),
                'user_for_sign' => true,
                'email' => 'client_' . $bid->principal->id . '@nodomain.com',
                'password' => Helper::generateHash(time()),
            ];

            $userService = new UserService();
            $dto = ClassTransformer::transform(CreateUser::class, $data);
            $user = $userService->create($dto);

            EntityUser::query()
                ->firstOrCreate(['user_id' => $user->id, 'entity_id' => $bid->principal->id]);
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return $user;
    }

    /**
     * @param \App\Models\Bids\Bid                       $bid
     * @param \App\Source\PartnerIntegration\YoRobot\YoRobotBidService $yorobotService
     * @param \App\Service\Bid\BidService           $bidService
     *
     * @return void
     * @throws AuthException
     */
    public function refreshAnketaGeneratableDocuments(Bid $bid): void
    {
        $bidService = new BidService();

        $yorobotService = new YoRobotBidService();
        $yorobotService->setHost($bid->source);
        $documents = $yorobotService->downloadAnketaGeneratableDocuments((int)$bid->external_id);

        (new LogService())->logBigObject(
            sprintf('Заявка %d. Получаем сгенерированные документы с банка', $bid->id) . PHP_EOL,
            $documents
        );

        foreach ($documents as $document) {
            $content = base64_decode($document->base64);
            $bidService->refreshDocument($bid, $document->name, $document->baseName, $content);
        }

    }

    /**
     * @param Bid $bid
     * @return void
     * @throws AuthException
     */
    public function refreshAnketaGeneratableDocumentsForGroup(Bid $bid): void
    {
        /** @var Bid $bidItem */
        foreach ($bid->list as $bidItem) {
            if (!$bid->user->can('canRefreshGeneratableDocuments', $bidItem)) {
                Log::warning(
                    sprintf(
                        'Не можем перегенерить документы по заявке %d со статусом %d, тк заявка не соответствует требуемым условиям',
                        $bidItem->id,
                        $bidItem->status
                    )
                );
                continue;
            }
            $this->refreshAnketaGeneratableDocuments($bidItem);
        }
    }

    /**
     * @param Bid $bid
     * @return void
     */
    public function sendDataAndDocumentsForGroup(Bid $bid): void
    {
        /** @var Bid $bidItem */
        foreach ($bid->list as $bidItem) {
            if (!$bid->user->can('canSendFullBidToYorobot', $bidItem)) {
                Log::warning(
                    sprintf(
                        'Не можем отправить данные по заявке %d со статусом %d, на домен банка, тк заявка не соответствует требуемым условиям',
                        $bidItem->id,
                        $bidItem->status
                    )
                );
                continue;
            }
            SendFullBidToYorobotJob::dispatchSync($bidItem);
        }
    }

    /**
     * @param \App\Models\Bids\Bid $bid
     *
     * @return string
     */
    public function getDomainForBid(Bid $bid): string
    {
        $agent = $this->getReferralAgent($bid);

        return $agent->personalDomain->url
            ?? parse_url(config('app.url'), PHP_URL_HOST);
    }

    public function applyPostScoringStartStamp(Bid $bid): void
    {
        /** @var BidMeta $meta */
        $meta = $bid->meta()->firstOrCreate();
        $meta->resetPostScoringInfo()
            ->setPostscoringStartStamp(now())
            ->save();
    }

    public function applyPostScoringFinishStamp(Bid $bid): void
    {
        /** @var BidMeta $meta */
        $meta = $bid->meta()->firstOrCreate();
        $meta->setPostscoringFinishStamp(now())
            ->save();
    }

    public function resetPostScoringInfo(Bid $bid): void
    {
        if ($bid->meta === null) {
            return;
        }

        $bid->meta->resetPostScoringInfo()->save();
    }

}
