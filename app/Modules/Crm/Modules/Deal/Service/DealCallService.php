<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Jobs\Deal\DealCallJob;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Repository\DealCallRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;

readonly class DealCallService
{
    public function __construct(
        private DealCallRepository $repository
    )
    {
    }

    /**
     * @param CrmDeal $deal
     *
     * @return string|null
     */
    public function checkCalls(CrmDeal $deal): ?string
    {
        if (
            empty($deal->manager->sipuni_channels)
            && (empty($deal->manager->sipuni_name) || empty($deal->manager->sipuni_short_number))
        ) {
            return 'Необходимо настроить SIPUNI менеджера';
        }
        return null;
    }

    /**
     * @param CrmDeal $deal
     * @param User    $user
     *
     * @return Collection
     */
    public function getCalls(CrmDeal $deal, User $user): Collection
    {
        $phones = $this->getPhones($deal, $user);
        $result = new Collection();
        foreach ($phones as $phone) {
            $result->push([
                'phone' => $phone,
                'items' => $this->repository->getByDealAndPhone($deal, $phone)
            ]);
        }
        DealCallJob::dispatch(
            $deal,
            $phones,
            Config::get('sipuni'),
            Config::get('broadcasting.connections.centrifugo')
        );
        return $result;
    }

    private function getPhones($deal, User $user): Collection
    {
        $phones = $deal->company
            ? $deal->company->entity->getAllowedContacts($user)->pluck('phone')
            : new Collection();
        $phones = $phones->merge($deal->getAllowedContacts($user)->pluck('phone'));
        return $phones->map(function ($phone) {
            return preg_replace('/[^0-9]/', '', $phone);
        })->filter(fn($item) => !empty($item) && strlen($item) === 11)->unique();
    }
}
