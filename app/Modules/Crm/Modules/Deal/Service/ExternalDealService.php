<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Enums\Sipuni\SipuniEventEnum;
use App\Enums\Sipuni\SipuniHangUpStatusEnum;
use App\Models\User;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use App\Modules\Crm\Modules\Deal\Dto\SipuniEventDto;
use App\Modules\Crm\Modules\Deal\Repository\DealRepository;
use Carbon\Carbon;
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
        if ($dto->event !== SipuniEventEnum::HANG_UP) {
            return;
        }
        if (empty($dto->shortSrcNum)) {
            return;
        }
        // Схема: Входящая
        if ($dto->treeNumber !== "000106414") {
            return;
        }
        // Статус: "Вызов отвечен"
        if ($dto->status !== SipuniHangUpStatusEnum::ANSWER) {
            return;
        }

        Log::debug('[SIPUNI] схема ВХОДЯЩАЯ' . PHP_EOL, [
            'dto' => $dto
        ]);

        // Ищем звонок
        $source = new SipuniSource(Config::get('sipuni.user'), Config::get('sipuni.secret'));
        $calls = $source->importByChannel($dto->timestamp, $dto->timestamp, $dto->treeNumber);
        $call = $calls->first(fn (SipuniExportDto $sipuniExportDto) => $sipuniExportDto->sipuniId === $dto->callId);
        if (!$call) {
            Log::warning('[SIPUNI] вызов не найден' . PHP_EOL, [
                'calls' => $calls
            ]);
            return;
        }

        $users = DB::select("SELECT id FROM users WHERE CONCAT(sipuni_short_number, ' (', sipuni_name, ')') = ?", [
            $call->toAnswer
        ]);
        if (empty($users)) {
            Log::warning('[SIPUNI] менеджер не найден' . PHP_EOL, [
                'toAnswer' => $call->toAnswer
            ]);
            return;
        }

        $deals = $this->dealRepository->getDealsByWPRequest($dto->timestamp, $dto->srcNum);
        if (empty($deals)) {
            Log::warning('[SIPUNI] подходящие сделки не найдены' . PHP_EOL, [
                'timestamp' => $dto->timestamp,
                'srcNum' => $dto->srcNum,
            ]);
            return;
        }

        foreach ($deals as $item) {
            /** @var CrmDeal $deal */
            $deal = CrmDeal::find($item->id);
            $deal->responsible_user_id = $users[0]->id;
            $deal->manager_user_id = $users[0]->id;
            $deal->save();
            Log::debug('[SIPUNI] менеджер установлен' . PHP_EOL, [
                'deal' => $deal->id,
                'manager' => $deal->manager_user_id,
            ]);
        }
    }
}
