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
        if (empty($deal->manager->sipuni_channels)) {
            return 'Необходимо указать каналы менеджера в SIPUNI';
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
        $phones = collect([$deal->company->entity->contact_phone ?? null]);
        if ($deal->company ?? null) {
            $phones = $phones->merge(
                $deal->company->entity->getAllowedContacts($user)->pluck('phone')
            );
        }
        return $phones->map(function ($phone) {
            return preg_replace('/[^0-9]/', '', $phone);
        })->filter(fn($item) => !empty($item) && strlen($item) === 11);
    }
}
