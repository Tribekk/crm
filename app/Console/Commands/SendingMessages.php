<?php

namespace App\Console\Commands;

use App\Models\Bids\Bid;
use App\Models\User;
use App\Notifications\Events\AgentRegisteredNotification;
use App\Notifications\Events\BidDocumentRequestNotification;
use App\Notifications\Events\ChangeBidStatusNotification;
use App\Service\User\UserAdminService;
use Illuminate\Console\Command;

/**
 * Class SendingMessages
 *
 * @package App\Console\Commands
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class SendingMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sending {name} {object} {user?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ручная отправка уведомлений';

    /** @var User|null Пользователь, получающий уведомление */
    private ?User $user = null;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if ($this->argument('user')) {
            $this->user = User::find($this->argument('user')) ?? null;
        }
        $method = $this->argument('name');
        if (!method_exists($this, $method)) {
            $this->warn("Метод \"{$method}\" не найден");
            return;
        }
        $this->{$method}($this->argument('object'));
    }

    /**
     * Уведомление "Регистрация нового агента"
     *
     * @param string $userId
     *
     * @return void
     */
    private function agentRegisteredNotification(string $userId): void
    {
        // php artisan sending agentRegisteredNotification 018dc6c5-69ee-70d3-9a9e-40f8e00fa5b4
        $this->info("Уведомление \"Регистрация нового агента\"");
        /** @var User $user */
        $user = User::find($userId);
        if (!$user) {
            $this->warn("Пользователь с ID=\"{$userId}\" не найден");
            return;
        }
        if (!$user->isAgent()) {
            $this->warn("Пользователь \"{$user->fio}\" не является агентом");
            return;
        }
        if ($this->user) {
            $this->user->notify(new AgentRegisteredNotification($user->agent));
        } else {
            UserAdminService::notify(
                new AgentRegisteredNotification($user->agent)
            );
        }
        $this->info("Уведомление отправлено");
    }

    /**
     * Уведомление "Запрос нового дополнительного документа"
     *
     * @param string $bidId
     *
     * @return void
     */
    private function bidDocumentRequestNotification(string $bidId): void
    {
        // php artisan sending bidDocumentRequestNotification 018dca99-40a4-7104-ad29-cfa9bd854af1
        $this->info("Уведомление \"Запрос нового дополнительного документа\"");
        $bid = Bid::find($bidId);
        if (!$bid) {
            $this->warn("Заявка с ID=\"{$bidId}\" не найдена");
        }
        if ($this->user) {
            $this->user->notify(new BidDocumentRequestNotification($bid, 'Паспорт гражданина ЮАР'));
        } else {
            $bid->user->notify(
                new BidDocumentRequestNotification($bid, 'Паспорт гражданина ЮАР')
            );
        }
    }

    private function changeBidStatusNotification(string $bidId): void
    {
        // php artisan sending changeBidStatusNotification 018dca99-40a4-7104-ad29-cfa9bd854af1 018dc6ac-51c4-7000-a04e-29d51b19cf12
        $this->info("Уведомление \"Изменение статуса заявки\"");
        $bid = Bid::find($bidId);
        if (!$bid) {
            $this->warn("Заявка с ID=\"{$bidId}\" не найдена");
        }
        if ($this->user) {
            $this->user->notify(new ChangeBidStatusNotification($bid));
        } else {
            $bid->user->notify(
                new ChangeBidStatusNotification($bid)
            );
        }
    }
}
