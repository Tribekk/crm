<?php

namespace App\Repository\Contact;

use App\Http\Dto\Agent\CriteriaDto;
use App\Http\Dto\Contact\ContactDto;
use App\Models\Agent;
use App\Models\Contact;
use App\Models\User;
use App\Repository\Agent\Dto\AgentDto;
use App\Repository\BaseAbstract;
use Illuminate\Contracts\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class ContactRepository
 *
 * @package App\Repository\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ContactRepository extends BaseAbstract
{
    /**
     * ContactRepository constructor.
     *
     * @param Contact $contact
     */
    public function __construct(Contact $contact)
    {
        parent::__construct($contact);
    }

    /**
     * @param string     $model
     * @param string     $id
     * @param Collection $contacts
     * @param User       $user
     *
     * @return void
     */
    public function sync(string $model, string $id, Collection $contacts, User $user): void
    {
        /** @var ContactDto $dto */
        foreach ($contacts as $dto) {
            if ($user->id !== $dto->ownerId && !is_null($dto->ownerId)) {
                continue;
            }
            if ($dto->removable) {
                if (!empty($dto->id)) {
                    $this->deleteById($dto->id);
                }
                continue;
            }
            $contact = empty($dto->id) ? new Contact() : Contact::find($dto->id);
            $contact->contactable_type = $model;
            $contact->contactable_id = $id;
            $contact->fio = $dto->fio;
            $contact->phone = $dto->phone;
            $contact->email = $dto->email;
            $contact->owner_id = $dto->ownerId;
            $contact->save();
        }
    }
}
