<?php

declare(strict_types=1);

namespace App\Http\Resources\Contact;

use App\Models\Entity\Entity;
use App\Models\Entity\EntityDirector;
use App\Models\Entity\EntityFounder;
use App\Modules\Crm\Models\CrmEntity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

/**
 * Class ContactEntityResources
 *
 * @package App\Http\Resources\Contact
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ContactEntityResources extends JsonResource
{
    public function __construct(
        private readonly CrmEntity $entity
    )
    {
        parent::__construct($entity);
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'short_name' => $this->entity->short_name,
            'full_name' => $this->entity->full_name,
            'inn' => $this->entity->inn,
            'ogrn' => $this->entity->ogrn,
            'kpp' => $this->entity->kpp,
            'contact_email' => $this->entity->contact_email,
            'contact_phone' => $this->entity->contact_phone,
            'contact_site' => $this->entity->contact_site,
            'address' => $this->entity->address,
            'registration_date' => $this->entity->registration_date,
            'bank_bik' => $this->entity->bank_bik,
            'bank_name' => $this->entity->bank_name,
            'bank_correspondent_account' => $this->entity->bank_correspondent_account,
            'bank_account_number' => $this->entity->bank_account_number,
            'director' => $this->director($this->entity->director),
            'founders' => $this->founders($this->entity->founders),
        ];
    }

    private function director(EntityDirector|null $director): array
    {
        if (empty($director)) {
            return [];
        }
        return [
            'first_name' => $director->person->first_name ?? null,
            'last_name' => $director->person->last_name ?? null,
            'middle_name' => $director->person->middle_name ?? null,
            'position' => $director->position ?? null,
            'power_document' => $director->power_document
        ];
    }

    private function founders(Collection $founders): array
    {
        return $founders->map(function (EntityFounder $founder) {
            return [
                'document_code' => $founder->person->document_code,
                'document_date' => $founder->person->document_date,
                'document_issued' => $founder->person->document_issued,
                'document_number' => $founder->person->document_number,
                'document_series' => $founder->person->document_series,
                'document_type' => $founder->person->document_type,
                'inn' => $founder->person->inn,
                'fio' => $founder->person->getFullNameAttribute(),
                'first_name' => $founder->person->first_name,
                'last_name' => $founder->person->last_name,
                'middle_name' => $founder->person->middle_name,
                'share' => $founder->share ?? 0.0,
            ];
        })->toArray();
    }

}
