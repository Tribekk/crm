<?php

namespace App\Modules\External\Service;

use App\Enums\Sipuni\SipuniEventEnum;
use App\Enums\Sipuni\SipuniHangUpStatusEnum;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealSipuni;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use App\Modules\Crm\Modules\Deal\Repository\DealRepository;
use App\Modules\Crm\Modules\Deal\Service\DealService;
use App\Modules\External\Dto\SipuniEventDto;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Sipuni\Source\Dto\SipuniExportDto;
use Modules\Sipuni\Source\SipuniSource;

readonly class ExternalDealService
{
    public function __construct(private DealService    $service,
                                private DealRepository $dealRepository,)
    {
    }

    /**
     * @param SaveDealDto $dto
     * @param string|null $comment
     *
     * @return string
     * @throws \Exception
     */
    public function createByWPForm(SaveDealDto $dto, string|null $comment): string
    {
        $deal = $this->service->create($dto);
        $deal->comments()->create(['message' => $comment, 'user_id' => $dto->currentUser->id]);
        return $deal->id;
    }

    /**
     * @param SipuniEventDto $dto
     *
     * @return void
     */
    public function sipuniEvent(SipuniEventDto $dto): void
    {
        if (empty($dto->srcNum)) {
            return;
        }

        Log::debug("[SIPUNI] схема ВХОДЯЩАЯ [{$dto->callId}]: {$dto->srcNum}" . PHP_EOL, [
            'timestamp' => $dto->timestamp->format('d.m.Y H:i:s'),
            'dto' => $dto,
        ]);

//        if ($dto->event !== SipuniEventEnum::HANG_UP) {
//            return;
//        }

        // Ищем звонок
        $source = new SipuniSource(Config::get('sipuni.user'), Config::get('sipuni.secret'));
        $calls = $source->importByChannel($dto->timestamp, null, $dto->treeNumber);
        $call = $calls->first(fn (SipuniExportDto $sipuniExportDto) => $sipuniExportDto->sipuniId === $dto->callId);
        if (!$call) {
            Log::warning("[SIPUNI] вызов не найден [{$dto->callId}]: {$dto->srcNum}" .PHP_EOL, [
                'timestamp' => $dto->timestamp->format('d.m.Y H:i:s'),
                'calls' => $calls,
            ]);
            return;
        }
        Log::debug("[SIPUNI] вызов найден [{$dto->callId}]: {$dto->srcNum}" .PHP_EOL, [
            'call' => $call
        ]);

        // Ищем сделки, куда добавить звонок
        $deals = $this->dealRepository->getDealsByWPRequest($dto->timestamp->clone()->addHours(-5), $dto->srcNum);
        if (empty($deals)) {
            Log::warning("[SIPUNI] подходящие сделки не найдены [{$dto->callId}]: {$dto->srcNum}" . PHP_EOL, [
                'timestamp' => $dto->timestamp,
                'srcNum' => $dto->srcNum,
            ]);
            return;
        }

        $userId = null;
        if (!empty($call->toAnswer)) {
            $users = DB::select("SELECT id FROM users WHERE CONCAT(sipuni_short_number, ' (', sipuni_name, ')') = ?", [
                $call->toAnswer
            ]);
            $userId = empty($users) ? null : $users[0]->id;
            Log::debug("[SIPUNI] менеджер [{$dto->callId}]: {$dto->srcNum}" . PHP_EOL, [
                'manager' => empty($users) ? '-' : $users[0]->fio
            ]);
        }

        foreach ($deals as $item) {
            /** @var CrmDeal $deal */
            $deal = CrmDeal::find($item->id);
            if ($userId) {
                $deal->responsible_user_id = $userId;
                $deal->manager_user_id = $userId;
                $deal->save();
                Log::debug("[SIPUNI] менеджер установлен [{$dto->callId}]: {$dto->srcNum}" . PHP_EOL, [
                    'deal' => $deal->id,
                    'manager' => $deal->manager_user_id,
                ]);
            }

            $path = $source->record($call->sipuniId, "deals/{$deal->id}/call");
            $data = [
                'sipuni_id' => $call->sipuniId,
                'crm_deal_id' => $deal->id,
                'type' => $call->type,
                'status' => $call->status,
                'date' => $call->date,
                'scheme' => $call->scheme,
                'from' => $call->from,
                'to' => $call->to,
                'to_answer' => $call->toAnswer,
                'call_duration' => $call->callDuration,
                'conversation_duration' => $call->conversationDuration,
                'response_time' => $call->responseTime,
                'label' => $call->label,
                'initiator' => $call->initiator,
                'path' => $path,
                'is_new_client' => $call->isNewClient,
            ];
            CrmDealSipuni::create($data);
            Log::debug("[SIPUNI] звонок в сделке зафиксирован [{$dto->callId}]: {$dto->srcNum}" . PHP_EOL, [
                'deal' => $deal->id,
                'data' => $data,
            ]);
        }
    }
}
