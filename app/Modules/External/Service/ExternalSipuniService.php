<?php

namespace App\Modules\External\Service;

use App\Enums\Sipuni\SipuniEventEnum;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealSipuni;
use App\Modules\Crm\Modules\Deal\Repository\DealRepository;
use App\Modules\External\Dto\SipuniEventDto;
use App\Source\Telegram\TelegramSource;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Modules\Sipuni\Source\Dto\SipuniExportDto;
use Modules\Sipuni\Source\SipuniSource;
use Opekunov\Centrifugo\Centrifugo;
use Opekunov\Centrifugo\Exceptions\CentrifugoConnectionException;
use Opekunov\Centrifugo\Exceptions\CentrifugoException;
use Throwable;

readonly class ExternalSipuniService
{
    public function __construct(
        private ExternalDealService $externalDealService,
        private DealRepository $dealRepository
    )
    {
    }

    /**
     * @param SipuniEventDto $dto
     *
     * @return void
     */
    public function event(SipuniEventDto $dto): void
    {
        if (empty($dto->srcNum)) {
            return;
        }

        if ($dto->event === SipuniEventEnum::CALL) {
            $this->call($dto);
        }

        if ($dto->event === SipuniEventEnum::ANSWER) {
            $this->answer($dto);
        }

        if ($dto->event === SipuniEventEnum::HANG_UP) {
            $this->hangUp($dto);
        }
    }

    /**
     * Обработка входящего звонка
     *
     * @param SipuniEventDto $dto
     *
     * @return void
     */
    private function call(SipuniEventDto $dto): void
    {
        $debug = "[SIPUNI] ID = {$dto->callId}: {$dto->srcNum}" . PHP_EOL;
        $debug .= "- входящий звонок" . PHP_EOL;

        if (empty($dto->shortDstNum) || $dto->shortDstNum === 'Envybox__id103727') {
            $debug .= "- не определен shortDstNum" . PHP_EOL;
            $this->log($debug);
            return;
        }

        if ($dto->shortDstNum === '8007778801_id103727') {
            $this->createDeal($dto);
            return;
        }

        /** @var User $user */
        $user = User::where('sipuni_short_number', $dto->shortDstNum)->first();
        if (!$user) {
            $debug .= "- пользователь с shortDstNum = {$dto->shortDstNum} не найден" . PHP_EOL;
            $this->log($debug);
            return;
        }

        $deals = $this->getDeals($dto);
        if (empty($deals)) {
            $debug .= "- не нашли сделки созданные с " . $dto->timestamp->clone()->addHours(-5)->format('d.m.Y H:i:s') . " с номером телефона клиента {$dto->srcNum}" . PHP_EOL;
            $this->log($debug);
            return;
        }
        $debug .= "- нашли сделки созданные с " . $dto->timestamp->clone()->addHours(-5)->format('d.m.Y H:i:s') . " с номером телефона клиента {$dto->srcNum}:" . PHP_EOL;
        $debug .= implode(';', collect($deals)->pluck('id')->toArray()) . PHP_EOL;

        try {
            $centrifugo = new Centrifugo();
            $centrifugo->publish("fkc:user-{$user->id}", [
                'action' => 'notificationSipuniCall',
                'data' => [
                    'number' => $dto->shortSrcNum,
                    'callId' => $dto->callId,
                    'dealIds' => collect($deals)->pluck('id')->toArray()
                ]
            ]);
            $debug .= "- пользователю \"{$user->fio}\" отправлено уведомление" . PHP_EOL;
        } catch (CentrifugoConnectionException|CentrifugoException $e) {
            Log::error("Ошибка отправки ws: fkc:user-{$user->id}" . PHP_EOL, [
                'error' => $e->getMessage()
            ]);
            $debug .= "- пользователю \"{$user->fio}\" уведомление не отправлено" . PHP_EOL;
        }

        $users = Cache::get("SIPUNI.EVENT.CALL:{$dto->callId}.USERS", []);
        $users[] = $user->id;
        Cache::set("SIPUNI.EVENT.CALL:{$dto->callId}.USERS", $users);
        $debug .= "- уведомление отображено пользователям: " . implode(';', $users) . PHP_EOL;

        $this->log($debug);
    }

    /**
     * Обработка на взятие трубки
     *
     * @param SipuniEventDto $dto
     *
     * @return void
     */
    private function answer(SipuniEventDto $dto): void
    {
        $debug = "[SIPUNI] ID = {$dto->callId}: {$dto->srcNum}" . PHP_EOL;
        $debug .= "- ответ на вызов" . PHP_EOL;

        if (empty($dto->shortDstNum) || $dto->shortDstNum === 'Envybox__id103727') {
            $debug .= "- не определен shortDstNum" . PHP_EOL;
            $this->log($debug);
            return;
        }

        /** @var User $manager */
        $manager = User::where('sipuni_short_number', $dto->shortDstNum)->first();

        $users = Cache::get("SIPUNI.EVENT.CALL:{$dto->callId}.USERS", []);
        $debug .= "- удаляем уведомление для пользователей: " . implode(";", $users) . PHP_EOL;
        $centrifugo = new Centrifugo();
        foreach ($users as $userId) {
            if ($manager && $manager->id === $userId) {
                continue;
            }
            try {
                $centrifugo->publish("fkc:user-{$userId}", [
                    'action' => 'notificationSipuniCallCancel',
                    'data' => ['callId' => $dto->callId]
                ]);
                $debug .= "    - \"{$userId}\" удалили" . PHP_EOL;
            } catch (CentrifugoConnectionException|CentrifugoException $e) {
                Log::error("Ошибка отправки ws: fkc:user-{$userId}" . PHP_EOL, [
                    'error' => $e->getMessage()
                ]);
                $debug .= "    - \"{$userId}\" не удалили" . PHP_EOL;
            }
        }
        Cache::forget("SIPUNI.EVENT.CALL:{$dto->callId}.USERS");

        if (!$manager) {
            $debug .= "- пользователь с shortDstNum = {$dto->shortDstNum} не найден" . PHP_EOL;
            $this->log($debug);
            return;
        }
        $debug .= "- пользователь с shortDstNum = {$dto->shortDstNum} найден: {$manager->fio}" . PHP_EOL;

        // Ищем сделки, куда добавить звонок
        $deals = $this->getDeals($dto);
        if (empty($deals)) {
            $debug .= "- не нашли сделки созданные с " . $dto->timestamp->clone()->format('d.m.Y H:i:s') . " с номером телефона клиента {$dto->srcNum}" . PHP_EOL;
            $this->log($debug);
            return;
        }

        foreach ($deals as $item) {
            /** @var CrmDeal $deal */
            $deal = CrmDeal::find($item->id);
            if (!$deal) {
                continue;
            }
            $deal->responsible_user_id = $manager->id;
            $deal->manager_user_id = $manager->id;
            $deal->department_id = $manager->department_id;
            $deal->save();
            $debug .= "    - изменили менеджера для сделки {$deal->id}" . PHP_EOL;

            try {
                $centrifugo->publish("fkc:deal-{$deal->id}", [
                    'action' => 'deal/loadDeal',
                    'data' => $deal->id,
                ]);
                Log::debug("Отправлен ws: fkc:deal-{$deal->id}" . PHP_EOL);
            } catch (Throwable $exception) {
                Log::error("Ошибка отправки ws: fkc:deal-{$deal->id}" . PHP_EOL . $exception->getMessage(), [
                    'exception' => $exception
                ]);
            }
        }

        $this->log($debug);
    }

    /**
     * Положили трубку
     *
     * @param SipuniEventDto $dto
     *
     * @return void
     */
    private function hangUp(SipuniEventDto $dto): void
    {
        $debug = "[SIPUNI] ID = {$dto->callId}: {$dto->srcNum}" . PHP_EOL;
        $debug .= "- положили трубку" . PHP_EOL;

        $deals = Cache::get("SIPUNI.EVENT.CALL:{$dto->callId}.DEALS", []);
        if (empty($deals)) {
            $debug .= "- не нашли сделки в кеше " . PHP_EOL;
            $this->log($debug);
            return;
        }
        $debug .= "- получили сделки из кеша" . PHP_EOL;

        $call = $this->getCall($dto);
        if (!$call) {
            $debug .= "- звонок в статистике не найден" . PHP_EOL;
            $this->log($debug);
            return;
        }

        foreach ($deals as $item) {
            /** @var CrmDeal $deal */
            $deal = CrmDeal::find($item->id);
            $fromUser = User::where('sipuni_short_number', $call->from)->first();
            $toUser = User::where('sipuni_short_number', $call->to)->first();
            $data = [
                'sipuni_id' => $call->sipuniId,
                'crm_deal_id' => $deal->id,
                'type' => $call->type,
                'status' => $call->status,
                'date' => $call->date,
                'scheme' => $call->scheme,
                'from' => $call->from,
                'from_id' => $fromUser ? $fromUser->id : null,
                'to' => $call->to,
                'to_id' => $toUser ? $toUser->id : null,
                'to_answer' => $call->toAnswer,
                'call_duration' => $call->callDuration,
                'conversation_duration' => $call->conversationDuration,
                'response_time' => $call->responseTime,
                'label' => $call->label,
                'initiator' => $call->initiator,
                'path' => $this->getCallPath($call->sipuniId, $deal->id),
                'is_new_client' => $call->isNewClient,
            ];
            $dbCall = CrmDealSipuni::create($data);
            $debug .= "    - зафиксировали звонок в сделке {$deal->id}: {$dbCall->id}" . PHP_EOL;
        }

        Cache::forget("SIPUNI.EVENT.CALL:{$dto->callId}.DEALS");

        $this->log($debug);
    }

    private function createDeal(SipuniEventDto $dto): void
    {
        $debug = "[SIPUNI] ID = {$dto->callId}: {$dto->srcNum}" . PHP_EOL;
        $debug .= "- входящий звонок" . PHP_EOL;
        $debug .= "- клиент звонит сам - создаем сделку" . PHP_EOL;

        $dealId = $this->externalDealService->createByIncomingCall($dto->srcNum);
        $deal = CrmDeal::find($dealId);
        Cache::set("SIPUNI.EVENT.CALL:{$dto->callId}.DEALS", [$deal], 24 * 60 * 60);
        Log::debug("SIPUNI.EVENT.CALL:{$dto->callId}.DEALS" . PHP_EOL, [$deal]);

        $debug .= "- создали сделку {$dealId}" . PHP_EOL;

        $users = User::whereNotNull('sipuni_short_number')
            ->where('is_blocked', false)
            ->get();
        foreach ($users as $user) {
            try {
                $centrifugo = new Centrifugo();
                $centrifugo->publish("fkc:user-{$user->id}", [
                    'action' => 'notificationSipuniCall',
                    'data' => ['callId' => $dto->callId, 'dealIds' => [$dealId]]
                ]);
            } catch (CentrifugoConnectionException|CentrifugoException $e) {
                Log::error("Ошибка отправки ws: fkc:user-{$user->id}" . PHP_EOL, [
                    'error' => $e->getMessage()
                ]);
                $debug .= "- пользователю \"{$user->fio}\" уведомление не отправлено" . PHP_EOL;
            }
        }

        $users = collect($users)->pluck('id')->toArray();
        Cache::set("SIPUNI.EVENT.CALL:{$dto->callId}.USERS", $users);
        $debug .= "- уведомление отображено пользователям: " . implode(';', $users) . PHP_EOL;

        $this->log($debug);
    }

    /**
     * @param SipuniEventDto $dto
     *
     * @return SipuniExportDto|null
     */
    private function getCall(SipuniEventDto $dto): SipuniExportDto|null
    {
        // Ищем звонок
        $source = new SipuniSource(Config::get('sipuni.user'), Config::get('sipuni.secret'));
        $calls = $source->importByChannel($dto->timestamp, null, $dto->treeNumber);
        return $calls->first(fn(SipuniExportDto $sipuniExportDto) => $sipuniExportDto->sipuniId === $dto->callId);
    }

    /**
     * @param string $sipuniId
     * @param string $dealId
     *
     * @return string
     */
    private function getCallPath(string $sipuniId, string $dealId): string
    {
        // Ищем запись звонка
        $source = new SipuniSource(Config::get('sipuni.user'), Config::get('sipuni.secret'));
        return $source->record($sipuniId, "deals/{$dealId}/call");
    }

    /**
     * @param SipuniEventDto $dto
     *
     * @return array
     */
    private function getDeals(SipuniEventDto $dto): array
    {
        $deals = Cache::get("SIPUNI.EVENT.CALL:{$dto->callId}.DEALS", []);
        if (!empty($deals)) {
            return $deals;
        }
        // Ищем сделки, куда добавить звонок
        $deals = $this->dealRepository->getDealsByWPRequest(
            $dto->timestamp->clone()->addHours(-5),
            $dto->srcNum
        );
        Cache::set("SIPUNI.EVENT.CALL:{$dto->callId}.DEALS", $deals, 24 * 60 * 60);
        Log::debug("SIPUNI.EVENT.CALL:{$dto->callId}.DEALS" . PHP_EOL, $deals);
        return $deals;
    }

    /**
     * @param string $debug
     *
     * @return void
     */
    private function log(string $debug): void
    {
        Log::channel('sipuni')->debug($debug);
//        if (!empty(env('ADMIN_TG_ID', null))) {
//            TelegramSource::send(env('ADMIN_TG_ID', null), $debug);
//        }
    }
}
