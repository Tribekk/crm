<?php

namespace App\Modules\Crm\Modules\Company\Service;

use App\Http\Dto\Entity\EntityFounderDto;
use App\Jobs\EntityFullData\CrmCompanyFullData;
use App\Models\Contact;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmEntity as Entity;
use App\Modules\Crm\Modules\Company\Dto\AddCommentDto;
use App\Modules\Crm\Modules\Company\Dto\SaveCompanyDto;
use App\Modules\Crm\Modules\Company\Repository\CompanyRepository;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\Contact as ContactDto;
use App\Modules\Crm\Modules\Deal\Events\CompanyCreated;
use App\Modules\Crm\Modules\Deal\Events\CompanyUpdated;
use App\Repository\Entity\EntityDirectorRepository;
use App\Repository\Entity\EntityFounderRepository;

readonly class CompanyService
{
    public function __construct(
        private CompanyRepository $companyRepository,
    )
    {
    }

    /**
     * @param SaveCompanyDto $companyDto
     *
     * @return CrmCompany
     */
    public function updateOrCreate(SaveCompanyDto $companyDto): CrmCompany
    {
        $company = $this->companyRepository->findBy($companyDto->inn, $companyDto->ogrn);

        if (!$company) {
            $company = $this->create($companyDto);
        } else {
            $company = $this->update($company, $companyDto);
        }

        return $company;
    }

    public function create(SaveCompanyDto $companyDto): CrmCompany
    {
        $entity = $this->createEntity($companyDto);

        $company = new CrmCompany();
        $company->stackEvent(new CompanyCreated($company, $companyDto->currentUserId));

        $company->entity_id = $entity->id;
        $company->inn = $companyDto->inn;
        $company->ogrn = $companyDto->ogrn;
        $company->warnings = $companyDto->warnings;
        $company->tags = $companyDto->tags;
        $company->creator_user_id = $companyDto->currentUserId;
        $company->responsible_user_id = $companyDto->currentUserId;
        $company->source_type = $companyDto->sourceType;
        $company->source_channel = $company->source_type === DealSourceType::ENTRY
            ? $companyDto->sourceChannel
            : null;
        $company->source_agent_id = $company->source_type === DealSourceType::AGENTS
            ? $companyDto->sourceAgentId
            : null;
        $company->source_agent_contact_id = ($company->source_type === DealSourceType::AGENTS && $company->source_agent_id)
            ? $companyDto->sourceAgentContactId
            : null;

        $company->save();

        CrmCompanyFullData::dispatch($company->entity);

        return $company;
    }

    private function createEntity(SaveCompanyDto $dto): Entity
    {
        return $this->updateEntity(new Entity(), $dto);
    }

    private function updateEntity(Entity $entity, SaveCompanyDto $dto): Entity
    {
        $entity->inn = $dto->inn;
        $entity->ogrn = $dto->ogrn;
        $entity->full_name = $dto->fullName;
        $entity->contact_phone = $dto->contactPhone;
        $entity->contact_email = $dto->contactEmail;
        $entity->contact_site = $dto->contactSite;
        $entity->bank_bik = $dto->bankBik;
        $entity->bank_account_number = $dto->bankAccountNumber;
        $entity->bank_name = $dto->bankName;
        $entity->bank_correspondent_account = $dto->bankCorrespondentAccount;
        $entity->save();

        if ($dto->director) {
            (new EntityDirectorRepository())
                ->updateOrCreate($entity, $dto->director);
        }

        /** @var EntityFounderDto $founder */
        foreach ($dto->founders as $founder) {
            (new EntityFounderRepository())
                ->updateOrCreate($entity, $founder);
        }

        $contactIds = [];
        /** @var ContactDto $contactDto */
        foreach ($dto->contacts as $contactDto) {
            $contact = new Contact();
            $contact->fio = $contactDto['fio'];
            $contact->phone = $contactDto['phone'];
            $contact->email = $contactDto['email'];
            if ($entity->wasRecentlyCreated || !($contactDto['id'] ?? null)) {
                $contact = $entity->contacts()->save($contact);
                $contactIds[] = $contact->getAttribute('id');
            } else {
                $entity->contacts()->where('id', $contactDto['id'])->update($contact->toArray());
                $contactIds[] = $contactDto['id'];
            }
        }
        $entity->contacts()->whereNotIn('id', $contactIds)->delete();
        $entity->refresh();
        return $entity;
    }

    public function update(CrmCompany $company, SaveCompanyDto $companyDto): CrmCompany
    {
        $company->stackEvent(new CompanyUpdated($company, $companyDto->currentUserId));

        $company->inn = $companyDto->inn;
        $company->ogrn = $companyDto->ogrn;
        $company->warnings = $companyDto->warnings;
        $company->tags = $companyDto->tags;
        $company->responsible_user_id = $companyDto->responsibleUserId;
        $company->source_type = $companyDto->sourceType;
        $company->source_channel = $company->source_type === DealSourceType::ENTRY
            ? $companyDto->sourceChannel
            : null;
        $company->source_agent_id = $company->source_type === DealSourceType::AGENTS
            ? $companyDto->sourceAgentId
            : null;
        $company->source_agent_contact_id = ($company->source_type === DealSourceType::AGENTS && $company->source_agent_id)
            ? $companyDto->sourceAgentContactId
            : null;

        $company->entity->stackEvent(new CompanyUpdated($company->entity, $companyDto->currentUserId));
        $this->updateEntity($company->entity, $companyDto);

        $company->save();

        CrmCompanyFullData::dispatch($company->entity);

        return $company;
    }

    public function addComment(CrmCompany $company, AddCommentDto $dto): void
    {
        $company->comments()->create($dto->toArray());
    }
}
