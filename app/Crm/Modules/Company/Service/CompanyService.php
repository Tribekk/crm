<?php

namespace App\Crm\Modules\Company\Service;

use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmEntity as Entity;
use App\Crm\Modules\Company\Dto\AddCommentDto;
use App\Crm\Modules\Company\Dto\SaveCompanyDto;
use App\Crm\Modules\Company\Repository\CompanyRepository;
use App\Crm\Modules\Deal\Dto\SaveDeal\Contact as ContactDto;
use App\Crm\Modules\Deal\Events\CompanyCreated;
use App\Crm\Modules\Deal\Events\CompanyUpdated;
use App\Enums\PersonTypeEnum;
use App\Jobs\EntityFullData\CrmCompanyFullData;
use App\Models\Contact;
use App\Models\Entity\EntityPerson;
use App\Models\Entity\Person;

class CompanyService
{
    public function __construct(
        private readonly CompanyRepository $companyRepository,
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

        CrmCompanyFullData::dispatch($company->entity);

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

        $company->save();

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
        $entity->full_name = $dto->full_name;
        $entity->contact_phone = $dto->contact_phone;
        $entity->contact_email = $dto->contact_email;
        $entity->contact_site = $dto->contact_site;
        $entity->bank_bik = $dto->bank_bik;
        $entity->bank_account_number = $dto->bank_account_number;
        $entity->bank_name = $dto->bank_name;
        $entity->bank_correspondent_account = $dto->bank_correspondent_account;
        $entity->save();

        $director = $entity->director;
        if (!$director) {
            $director = new Person();
            $director->type = PersonTypeEnum::DIRECTOR();
        }

        $director->first_name = $dto->director->first_name ?? null;
        $director->last_name = $dto->director->last_name ?? null;
        $director->middle_name = $dto->director->middle_name ?? null;
        $director->position = $dto->director->position ?? null;
        $director->power_document = $dto->director->power_document ?? null;
        $director->save();

        if ($director->wasRecentlyCreated) {
            $entityPerson = new EntityPerson();
            $entityPerson->entity_id = $entity->id;
            $entityPerson->person_id = $director->id;
            $entityPerson->save();
        }

        $contactIds = [];
        /** @var ContactDto $contactDto */
        foreach ($dto->contacts as $contactDto) {
            $contact = new Contact();

            $contact->fio = $contactDto->fio;
            $contact->position = $contactDto->position;
            $contact->phones = $contactDto->phones;
            $contact->emails = $contactDto->emails;

            if ($entity->wasRecentlyCreated || !$contactDto->id) {
                $contact = $entity->contacts()->save($contact);
                $contactIds[] = $contact->getAttribute('id');
            } else {
                $entity->contacts()->where('id', $contactDto->id)->update($contact->toArray());
                $contactIds[] = $contactDto->id;
            }
        }

        $entity->contacts()->whereNotIn('id', $contactIds)->delete();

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

        $company->entity->stackEvent(new CompanyUpdated($company->entity, $companyDto->currentUserId));
        $this->updateEntity($company->entity, $companyDto);

        $company->save();

        return $company;
    }

    public function addComment(CrmCompany $company, AddCommentDto $dto): void
    {
        $company->comments()->create($dto->toArray());
    }
}
