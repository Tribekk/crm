<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Jobs\Deal\DealMailJob;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Repository\DealMailRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;

readonly class DealMailService
{
    public function __construct(
        private DealMailRepository $repository
    )
    {
    }

    /**
     * @param CrmDeal $deal
     *
     * @return string|null
     */
    public function checkMails(CrmDeal $deal): ?string
    {
        if (empty($deal->manager->mailSetting) || $deal->manager->mailSetting->isEmpty()) {
            return 'Необходимо настроить почту менеджера';
        }
        return null;
    }

    /**
     * @param CrmDeal $deal
     * @param User    $user
     *
     * @return Collection
     */
    public function getMails(CrmDeal $deal, User $user): Collection
    {
        $emails = $this->getEmails($deal, $user);
        $result = new Collection();
        foreach ($emails as $email) {
            $result->push([
                'email' => $email,
                'items' => $this->repository->getByDealAndEmail($deal, $email)
            ]);
        }
        DealMailJob::dispatch($deal, $emails, Config::get('broadcasting.connections.centrifugo'));
        return $result;
    }

    private function getEmails($deal, User $user): Collection
    {
        $emails = collect([$deal->company->entity->contact_email ?? null]);
        if ($deal->company ?? null) {
            $emails = $emails->merge(
                $deal->company->entity->getAllowedContacts($user)->pluck('email')
            );
        }
        return $emails->filter(fn($item) => !empty($item) && preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $item));
    }
}
