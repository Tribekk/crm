<?php

declare(strict_types=1);

namespace App\Service\Contact;

use App\Http\Dto\Contact\CriteriaDto;
use App\Http\Requests\Contact\CreateContactRequest;
use App\Http\Requests\Contact\UpdateContactRequest;
use App\Jobs\EntityFullData\OrganizationFullData;
use App\Models\Agent;
use App\Models\Contact;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmEntity;
use App\Modules\Crm\Modules\Deal\Repository\DealRepository;
use App\Repository\Contact\ContactRepository;
use App\Repository\Entity\EntityRepository;
use App\Repository\Person\PersonRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Class ContactService
 *
 * @package App\Service\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
readonly class ContactService
{
    public function __construct(
        private ContactRepository $repository,
        private EntityRepository $entityRepository,
        private PersonRepository $personRepository,
        private DealRepository   $dealRepository
    )
    {
    }

    /**
     * @param CriteriaDto $criteriaDto
     *
     * @return Collection|LengthAwarePaginator
     */
    public function list(CriteriaDto $criteriaDto): Collection|LengthAwarePaginator
    {
        return $this->repository->allByCriteria($criteriaDto);
    }

    /**
     * @param CreateContactRequest $request
     *
     * @return Contact
     */
    public function create(CreateContactRequest $request): Contact
    {
        $entity = $this->entityRepository->updateOrCreate($request->toEntityDto());
        OrganizationFullData::dispatch($entity);
        $person = $this->personRepository->create($request->toPersonDto());
        $contactDto = $request->toContactDto();
        $contactDto->personId = $person->id;
        return $this->repository->create($contactDto, CrmEntity::class, $entity->id);
    }

    /**
     * @param Contact              $contact
     * @param UpdateContactRequest $request
     *
     * @return Contact
     */
    public function update(Contact $contact, UpdateContactRequest $request): Contact
    {
        $contactDto = $request->toContactDto();
        if (empty($contact->person_id)) {
            $person = $this->personRepository->create($request->toPersonDto());
            $contactDto->personId = $person->id;
        } else {
            $this->personRepository->update($contact->person, $request->toPersonDto());
        }
        $this->entityRepository->updateOrCreate($request->toEntityDto());
        $contact->refresh();
        return $this->repository->update($contact, $contactDto);
    }

    /**
     * @param Contact $contact
     *
     * @return Collection
     */
    public function getDeals(Contact $contact): Collection
    {
        if (!($contact->contactable instanceof CrmEntity)) {
            return new Collection();
        }
        /** @var CrmCompany $company */
        $company = CrmCompany::where('entity_id', $contact->contactable_id)->first();
        if (!$company) {
            return new Collection();
        }
        return $this->dealRepository->getByCompany($company->id);
    }
}
