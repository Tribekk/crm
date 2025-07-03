<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Http\Dto\Contact\ContactDto;
use App\Models\Agent;
use App\Models\Contact;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealAgent;
use App\Repository\Contact\ContactRepository;

readonly class DealAgentService
{
    public function __construct(
        private CrmDeal $deal
    )
    {
    }

    /**
     * @param array $items
     * @param User  $user
     *
     * @return void
     */
    public function sync(array $items, User $user): void
    {
        collect($items)
            ->filter(fn($item) => !empty($item['agent_id']) && !($item['removable'] ?? false))
            ->each(function($item) use ($user) {
                $this->updateOrCreate($item);
                $this->contactsSync($item, $user);
            });
        $removable = collect($items)
            ->filter(fn($item) => !empty($item['id']) && ($item['removable'] ?? false))
            ->pluck('id');
        CrmDealAgent::whereIn('id', $removable)->delete();
    }

    /**
     * @param array $data
     *
     * @return CrmDealAgent
     */
    private function updateOrCreate(array $data): CrmDealAgent
    {
        return CrmDealAgent::updateOrCreate([
            'deal_id' => $this->deal->id,
            'agent_id' => $data['agent_id'],
        ], [
            'deal_id' => $this->deal->id,
            'agent_id' => $data['agent_id'],
            'entity_id' => $data['entity_id'] ?? null,
            'commission' => $data['commission'],
            'payment_status' => $data['payment_status'],
        ]);
    }

    /**
     * @param array $data
     * @param User  $user
     *
     * @return void
     */
    private function contactsSync(array $data, User $user): void
    {
        $contacts = collect($data['contacts'] ?? [])->map(function ($contact) use ($user) {
            $dto = new ContactDto();
            $dto->id = $contact['id'] ?? null;
            $dto->fio = $contact['fio'] ?? null;
            $dto->phone = $contact['phone'] ?? null;
            $dto->email = $contact['email'] ?? null;
            $dto->ownerId = $user->id;
            $dto->removable = $contact['removable'] ?? false;
            return $dto;
        });
        if ($contacts->isEmpty()) {
            return;
        }
        $contactRepository = new ContactRepository(new Contact());
        $contactRepository->sync(Agent::class, $data['agent_id'], $contacts, $user);
    }
}
