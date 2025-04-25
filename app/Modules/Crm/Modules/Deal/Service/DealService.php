<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Models\File;
use App\Models\User;
use App\Modules\Crm\Enums\ActiveClientState;
use App\Modules\Crm\Enums\DealCustomerType;
use App\Modules\Crm\Enums\InactiveClientState;
use App\Modules\Crm\Models\CrmBoard;
use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Company\Service\BeneficiaryService;
use App\Modules\Crm\Modules\Company\Service\CompanyService;
use App\Modules\Crm\Modules\Company\Service\CustomerService;
use App\Modules\Crm\Modules\Deal\Dto\AddAttachments\AddAttachmentsDto;
use App\Modules\Crm\Modules\Deal\Dto\AddAttachmentsFromCloud\AddAttachmentsDto as AddAttachmentsFromCloudDto;
use App\Modules\Crm\Modules\Deal\Dto\ChangeStateDto;
use App\Modules\Crm\Modules\Deal\Dto\DeleteAttachmentsDto;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use App\Modules\Crm\Modules\Deal\Events\DealCommissionUpdated;
use App\Modules\Crm\Modules\Deal\Events\DealCreated;
use App\Modules\Crm\Modules\Deal\Events\DealUpdated;
use App\Modules\Crm\Modules\Deal\Http\Requests\Deal\AddCommentRequest;
use App\Modules\Crm\Modules\Deal\Repository\DealAccountingDocumentRepository;
use App\Modules\Crm\Modules\Deal\Repository\DealRepository;
use App\Modules\Crm\Modules\Deal\Service\Document\DealAccountingDocumentGenerateRuleService;
use App\Modules\Crm\Modules\Deal\Service\Document\DealAccountingDocumentGenerateService;
use App\Service\Comment\CommentFileService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File as SupportFile;
use Illuminate\Support\Facades\Storage;

readonly class DealService
{
    public function __construct(
        private DealRepository     $dealRepository,
        private CompanyService     $companyService,
        private BeneficiaryService $beneficiaryService,
        private CustomerService    $customerService,
        private DealStorage        $storage,
    )
    {
    }

    /**
     * @param CrmBoard   $board
     * @param array|null $filter
     *
     * @return Collection
     */
    public function getDealsGroupByStatuses(
        CrmBoard $board,
        array|null $filter,
        string|null $state
    ): Collection
    {
        /** @var ActiveClientState|InactiveClientState $enum */
        $enum = $board->getStatusesEnum();
        $statuses = collect($enum::cases());
        if (!empty($state)) {
            $statuses = $statuses->filter(fn($status) => $status->value === $state);
        }
        return collect($statuses)->map(function (ActiveClientState|InactiveClientState $status) use ($filter) {
            $deals = $this->dealRepository->getAllWithRelationsByStatus($status->value, $filter);
            return [
                'state' => [
                    'id' => $status->value,
                    'title' => $status->getTitle(),
                    'color' => $status->getColor()
                ],
                'deals' => $deals,
            ];
        })->keyBy('state.id');
    }

    public function getDealsStat(CrmBoard $board, array|null $filter): CrmDeal
    {
        return $this->dealRepository->getStat($board->id, $filter);
    }

    public function getDealsStatGroupByStatuses(CrmBoard $board, array|null $filter): Collection
    {
        return collect($this->dealRepository->getStatByStatus($board->id, $filter))->keyBy('state');
    }

    /**
     * @throws \Exception
     */
    public function create(SaveDealDto $dto): CrmDeal
    {
        $deal = new CrmDeal();
        $deal->stackEvent(new DealCreated($deal, $dto->currentUser->id));
        $deal->creator_user_id = $dto->currentUser->id;
        return $this->performUpdate($deal, $dto);
    }

    /**
     * @throws \Exception
     */
    public function update(CrmDeal $deal, SaveDealDto $dto): CrmDeal
    {
        $deal->stackEvent(new DealUpdated($deal, $dto->currentUser->id));
        $deal->commission->stackEvent(new DealCommissionUpdated($deal->commission, $dto->currentUser->id));
        $result = $this->performUpdate($deal, $dto);
        $this->generateAllDocuments($deal);
        return $result;
    }

    /**
     * @param CrmDeal $deal
     *
     * @return void
     */
    public function generateAllDocuments(CrmDeal $deal): void
    {
        if (
            $deal->state === ActiveClientState::APPROVED->value
            || $deal->state === ActiveClientState::PAID->value
        ) {
            $generateService = new DealAccountingDocumentGenerateService(
                new DealAccountingDocumentRepository(),
                new DealAccountingDocumentGenerateRuleService(new DealAccountingDocumentRepository())
            );
            $generateService->generateAllByDealForcibly($deal);
        }
    }

    public function changeState(CrmDeal $deal, ChangeStateDto $dto): void
    {
        # TODO: логирование
        $this->dealRepository->changeState($dto);
    }

    public function addComment(CrmDeal $deal, AddCommentRequest $request): void
    {
        /** @var CrmComment $comment */
        $comment = $deal->comments()->create([
            'message' => $request->message,
            'user_id' => $request->user_id
        ]);
        (new CommentFileService())->upload($comment, $request->prepareAttachments);
    }

    /**
     * @param CrmDeal           $deal
     * @param AddAttachmentsDto $dto
     *
     * @return void
     */
    public function addAttachments(CrmDeal $deal, AddAttachmentsDto $dto): void
    {
        foreach ($dto->attachments as $attachment) {
            $location = $this->storage->put($deal->id, $attachment->originalBaseName, $attachment->content);

            $document = new File();
            $document->hash = md5(Storage::path($location));
            $document->name = SupportFile::name($location);
            $document->title = $attachment->originalBaseName;
            $document->path = $location;

            $document->fileable()->associate($deal);
            $document->save();
        }
    }

    /**
     * @param CrmDeal                    $deal
     * @param AddAttachmentsFromCloudDto $dto
     *
     * @return void
     */
    function addAttachmentsFromCloud(CrmDeal $deal, AddAttachmentsFromCloudDto $dto): void
    {
        foreach ($dto->sourceLocations as $location) {
            $sourceLocation = 'file-cloud/company-based/' . $location;
            $originalBaseName = SupportFile::basename($sourceLocation);

            $targetLocation = $this->storage->put($deal->id, $originalBaseName, Storage::get($sourceLocation));

            $document = new File();
            $document->hash = md5(Storage::path($targetLocation));
            $document->name = SupportFile::name($targetLocation);
            $document->title = $originalBaseName;
            $document->path = $targetLocation;

            $document->fileable()->associate($deal);
            $document->save();
        }
    }

    /**
     * @param CrmDeal              $deal
     * @param DeleteAttachmentsDto $dto
     *
     * @return void
     */
    public function deleteAttachments(CrmDeal $deal, DeleteAttachmentsDto $dto): void
    {
        foreach ($dto->attachmentIds as $id) {

            /** @var File $document */
            $document = $deal->files()->find($id);

            if (!$document) {
                continue;
            }

            $document->remove();
        }
    }

    /**
     * @param CrmDeal     $deal
     * @param SaveDealDto $dto
     *
     * @return CrmDeal
     * @throws \Exception
     */
    private function performUpdate(CrmDeal $deal, SaveDealDto $dto): CrmDeal
    {
        $user = User::find($dto->currentUser->id);
        if ($dto->company) {
            $company = $this->companyService->updateOrCreate($dto->company, $user);
        }

        $deal = DealStateService::stateUpdate($deal, $dto);

        $deal->title = $dto->title;
        $deal->preliminary_budget = $dto->preliminaryBudget;
        $deal->planned_date = $dto->plannedDate;
        $deal->paid_for = $dto->paidFor;
        $deal->exec_sum = $dto->execSum;
        $deal->credit_sum = $dto->creditSum;
        $deal->client_type = $dto->clientType;
        $deal->product_type = $dto->productType;
        $deal->product_purpose = $dto->productPurpose;
        $deal->source_type = $dto->sourceType;
        $deal->source_channel = $dto->sourceChannel;
        $deal->issued_channel = $dto->issuedChannel;
        $deal->profile_type = $dto->profileType;
        $deal->refusal_reason = $dto->refusalReason;
        $deal->board_id = $dto->board->id;
        $deal->company_id = $company->id ?? null;
        $deal->responsible_user_id = $dto->responsibleUser->id;
        $deal->manager_user_id = $dto->manager->id ?? null;
        $deal->department_id = $dto->department->id ?? null;
        $deal->has_been_in_analytics = $dto->hasBeenInAnalytics;
        $deal->organization_id = $dto->organizationId;
        $deal->warranty_end_date = $dto->warrantyEndDate;
        $deal->procurement_object = $dto->procurementObject;
        $deal->purchase_number = $dto->purchaseNumber;
        $deal->purchase_link = $dto->purchaseLink;
        $deal->purchase_contract_number = $dto->purchaseContractNumber;
        $deal = $this->customerUpdate($deal, $dto);
        $deal = $this->beneficiaryUpdate($deal, $dto);
        $deal->save();

        (new DealAgentService($deal))->sync($dto->agents, $user);
        (new DealCommissionService($deal))->calculate($dto->commission);

        $deal->refresh();

        return $deal;
    }

    private function customerUpdate(CrmDeal $deal, SaveDealDto $dto): CrmDeal
    {
        $deal->customer_type = $dto->customerType ?? DealCustomerType::CLIENT->value;
        if ($deal->customer_type === DealCustomerType::CLIENT->value) {
            $deal->customer_id = $deal->company->entity_id ?? null;
            return $deal;
        }
        if ($deal->customer_type === DealCustomerType::AGENT->value) {
            if ($dto->customer->id) {
                $deal->customer_id = $dto->customer->id;
                return $deal;
            }
            $deal->customer_type = DealCustomerType::CLIENT->value;
            $deal->customer_id = $deal->company->entity_id ?? null;
            return $deal;
        }
        $customer = $this->customerService->updateOrCreate($dto->toSaveCustomerDto());
        $deal->customer_id = $customer->id;
        return $deal;
    }

    private function beneficiaryUpdate(CrmDeal $deal, SaveDealDto $dto): CrmDeal
    {
        if (empty($deal->beneficiary_id)) {
            $beneficiary = $this->beneficiaryService->create($dto->toSaveBeneficiaryDto());
            $deal->beneficiary_id = $beneficiary->id;
        } else {
            $dto = $dto->toSaveBeneficiaryDto();
            $beneficiary = $deal->beneficiary;
            $beneficiary->inn = $dto->inn;
            $beneficiary->ogrn = $dto->ogrn;
            $beneficiary->kpp = $dto->kpp;
            $beneficiary->full_name = $dto->fullName;
            $beneficiary->save();
        }
        return $deal;
    }
}
