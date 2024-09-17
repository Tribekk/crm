<?php

namespace App\Crm\Modules\Deal\Service;

use App\Crm\Models\CrmComment;
use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Company\Service\CompanyService;
use App\Crm\Modules\Deal\Dto\AddAttachmentDto;
use App\Crm\Modules\Deal\Dto\AddCommentDto;
use App\Crm\Modules\Deal\Dto\ChangeStateDto;
use App\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use App\Crm\Modules\Deal\Events\DealCreated;
use App\Crm\Modules\Deal\Events\DealUpdated;
use App\Crm\Modules\Deal\Repository\DealRepository;
use App\Models\Documents\DocumentFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DealService
{
    public function __construct(
        private readonly DealRepository $dealRepository,
        private readonly CompanyService $companyService,
        private readonly DealStorage    $storage,
    )
    {
    }

    public function create(SaveDealDto $dto): CrmDeal
    {
        $deal = new CrmDeal();

        $deal->stackEvent(new DealCreated($deal, $dto->currentUser->id));
        $deal->creator_user_id = $dto->currentUser->id;

        return $this->performUpdate($deal, $dto);
    }

    public function update(CrmDeal $deal, SaveDealDto $dto): CrmDeal
    {
        $deal->stackEvent(new DealUpdated($deal, $dto->currentUser->id));

        return $this->performUpdate($deal, $dto);
    }

    public function changeState(CrmDeal $deal, ChangeStateDto $dto): void
    {
        # TODO: логирование
        $this->dealRepository->changeState($dto);
    }

    public function addComment(CrmDeal $deal, AddCommentDto $dto): void
    {
        $deal->comments()->create($dto->toArray());
    }

    public function addAttachment(CrmDeal $deal, AddAttachmentDto $dto): void
    {
        $location = $this->storage->put($deal->id, $dto->originalBaseName, $dto->content);

        $document = new DocumentFile();
        $document->hash = md5(Storage::path($location));
        $document->name = File::name($location);
        $document->title = File::basename($dto->originalBaseName);
        $document->path = $location;

        $document->fileable()->associate($deal);
        $document->save();
    }

    private function performUpdate(CrmDeal $deal, SaveDealDto $dto): CrmDeal
    {
        $company = $this->companyService->updateOrCreate($dto->toSaveCompanyDto());

        $deal->title = $dto->title;
        $deal->exec_sum = $dto->exec_sum;
        $deal->credit_sum = $dto->credit_sum;
        $deal->budget_company = $dto->budget_company;
        $deal->budget_agent = $dto->budget_agent;
        $deal->client_type = $dto->client_type;
        $deal->product_type = $dto->product_type;
        $deal->source_type = $dto->source_type;
        $deal->refusal_reason = $dto->refusal_reason;
        $deal->board_id = $dto->board->id;
        $deal->state = $dto->state;
        $deal->company_id = $company->id;
        $deal->responsible_user_id = $dto->responsibleUser->id;
        $deal->manager_user_id = $dto->manager->id ?? null;
        $deal->department_id = $dto->department->id ?? null;
        $deal->has_been_in_analytics = $dto->hasBeenInAnalytics;

        $deal->save();

        return $deal;
    }
}
