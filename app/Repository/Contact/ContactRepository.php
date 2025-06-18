<?php

namespace App\Repository\Contact;

use App\Helper\Helper;
use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Contact\CriteriaDto;
use App\Models\Contact;
use App\Models\User;
use App\Repository\BaseAbstract;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Database\Eloquent\Builder as EloquentBuilder;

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
     * Все с учетом фильтрации
     * Обычная пагинация
     *
     * @param CriteriaDto $criteria
     *
     * @return LengthAwarePaginator|Collection
     */
    public function allByCriteria(CriteriaDto $criteria): LengthAwarePaginator|Collection
    {
        $builder = $this->query
            ->select(['contacts.*', 'entities.short_name', 'entities.inn'])
            ->join('entities', 'entities.id', '=', 'contacts.contactable_id')
            ->join('crm_companies', 'crm_companies.entity_id', '=', 'entities.id');
        $this->access($builder, $criteria);
        $this->filter($builder, $criteria);
        $this->sort($builder, $criteria);
        return $criteria->paginate
            ? $builder->paginate($criteria->paginate->limit, ['*'], 'page', $criteria->paginate->page)
            : $builder->get();
    }

    public function create(ContactDto $dto, string $model, string $id): Contact
    {
        $contact = new Contact();
        $contact->owner_id = $dto->ownerId;
        $contact->contactable_type = $model;
        $contact->contactable_id = $id;
        $contact->person_id = $dto->personId;
        return $this->update($contact, $dto);
    }

    public function update(Contact $contact, ContactDto $dto): Contact
    {
        $contact->fio = $dto->fio ?? $contact->fio;
        $contact->phone = Helper::preparePhone($dto->phone ?? $contact->phone);
        $contact->email = $dto->email ?? $contact->email;
        $contact->owner_id = $contact->owner_id ?? $dto->ownerId;
        $contact->person_id = $contact->person_id ?? $dto->personId;
        $contact->position = $dto->position ?? $contact->position;
        $contact->save();
        return $contact;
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
            if (empty($dto->id)) {
                $this->create($dto, $model, $id);
            } else {
                $contact = Contact::find($dto->id);
                if (!is_null($contact->owner_id) && $contact->owner_id !== $user->id) {
                    continue;
                }
                $this->update($contact, $dto);
            }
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

    private function access(EloquentBuilder $builder, CriteriaDto $criteria): void
    {
        /** @var User $user */
        $user = User::find($criteria->userId);
        if ($user->hasPermissionTo('company.limit.my')) {
            $builder->where('crm_companies.responsible_user_id', $user->id);
        }
        if ($user->hasPermissionTo('company.limit.department')) {
            $builder->whereIn('crm_companies.responsible_user_id', $user->department->users->pluck('id'));
        }
        if (!$user->hasPermissionTo('company.read.contact')) {
            $builder->where('owner_id', $user->id);
        }
    }

    /**
     * @param EloquentBuilder $builder
     * @param CriteriaDto     $criteria
     *
     * @return void
     */
    private function filter(EloquentBuilder $builder, CriteriaDto $criteria): void
    {
        $builder->when(($criteria->filter->search), function (EloquentBuilder $eloquentBuilder) use ($criteria) {
            $eloquentBuilder->where('crm_companies.source_type', '!=', 'AGENTS')
                ->where(function (EloquentBuilder $eloquentSubBuilder) use ($criteria) {
                    $eloquentSubBuilder->where('fio', 'ilike', "%{$criteria->filter->search}%");
                    $eloquentSubBuilder->orWhere('phone', 'ilike', "%{$criteria->filter->search}%");
                    $eloquentSubBuilder->orWhere('email', 'ilike', "%{$criteria->filter->search}%");
                    $eloquentSubBuilder->orWhere('entities.short_name', 'ilike', "%{$criteria->filter->search}%");
                    $eloquentSubBuilder->orWhere('entities.full_name', 'ilike', "%{$criteria->filter->search}%");
                    $eloquentSubBuilder->orWhere('entities.inn', '=', $criteria->filter->search);
                    $eloquentSubBuilder->orWhere('entities.ogrn', '=', $criteria->filter->search);
                });
        });
    }

    /**
     * @param EloquentBuilder $builder
     * @param CriteriaDto     $criteria
     *
     * @return void
     */
    private function sort(EloquentBuilder $builder, CriteriaDto $criteria): void
    {
        if ($criteria->sort->column === 'short_name') {
            $criteria->sort->direction === 'desc'
                ? $builder->orderByDesc('entities.short_name')->orderByDesc('fio')
                : $builder->orderBy('entities.short_name')->orderBy('fio');
            return;
        }
        if ($criteria->sort->column === 'inn') {
            $criteria->sort->direction === 'desc'
                ? $builder->orderByDesc('entities.inn')->orderByDesc('fio')
                : $builder->orderBy('entities.inn')->orderBy('fio');
            return;
        }
        $criteria->sort->direction === 'desc'
            ? $builder->orderByDesc($criteria->sort->column)->orderByDesc('created_at')
            : $builder->orderBy($criteria->sort->column)->orderByDesc('created_at');
    }
}
