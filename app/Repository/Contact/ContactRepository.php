<?php

namespace App\Repository\Contact;

use App\Http\Dto\Contact\ContactDto;
use App\Models\Contact;
use App\Models\User;
use App\Repository\BaseAbstract;
use Illuminate\Support\Collection;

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
            if ($dto->removable) {
                if (!empty($dto->id)) {
                    $this->deleteByIdAndOwner($dto->id, $user->id);
                }
                continue;
            }
            $contact = empty($dto->id) ? new Contact() : Contact::find($dto->id);
            if (!is_null($contact->owner_id) && $contact->owner_id !== $user->id) {
                continue;
            }
            $contact->contactable_type = $model;
            $contact->contactable_id = $id;
            $contact->fio = $dto->fio;
            $contact->phone = $dto->phone;
            $contact->email = $dto->email;
            $contact->owner_id = $dto->ownerId;
            $contact->save();
        }
    }

    public function deleteByIdAndOwner(string $id, string $ownerId): bool
    {
        try {
            $model = $this->model->find($id);
            if (!is_null($model->owner_id) && $model->owner_id !== $ownerId) {
                return false;
            }
            return $model && $this->delete($model);
        } catch (\Exception $exception) {
            return false;
        }
    }
}
