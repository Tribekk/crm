<?php

declare(strict_types=1);

namespace App\Service\Contact;

use App\Http\Dto\Contact\CriteriaDto;
use App\Http\Requests\Contact\CreateContactRequest;
use App\Http\Requests\Contact\UpdateContactRequest;
use App\Http\Resources\Contact\ContactResources;
use App\Models\Contact;
use App\Repository\Contact\ContactRepository;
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
        private ContactRepository $repository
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
        return $this->repository->create($request->toContactDto());
    }

    /**
     * @param Contact              $contact
     * @param UpdateContactRequest $request
     *
     * @return Contact
     */
    public function update(Contact $contact, UpdateContactRequest $request): Contact
    {
        return $this->repository->update($contact, $request->toContactDto());
    }
}
