<?php

namespace App\Jobs\Deal;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealSipuni;
use Carbon\Carbon;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\Sipuni\Source\Dto\SipuniExportDto;
use Modules\Sipuni\Source\SipuniSource;
use Opekunov\Centrifugo\Centrifugo;
use Throwable;

class DealCallJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 1800;

    private bool $isCreate = false;

    /** Запрашивать для одной сделки не чаще раза в 5 минут */
    private const REDIS_TIMEOUT = 5 * 60;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly CrmDeal $deal,
        private readonly Collection $phones,
        protected array $sipuniConfig,
        protected array $centrifugoConfig
    )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (Cache::get("DEAL-CALLS:{$this->deal->id}")) {
            return;
        }

        $source = new SipuniSource($this->sipuniConfig['user'], $this->sipuniConfig['secret']);
//        Log::debug('[DealCallJob] start' . PHP_EOL, [
//            'dealId' => $this->deal->id,
//        ]);
        try {
            $this->importByChannel($source);
            $this->importByAnswer($source);
            Cache::set("DEAL-CALLS:{$this->deal->id}", true, self::REDIS_TIMEOUT);
        } catch (Throwable $e) {
            Log::error("Ошибка экспорта звонков: " . $e->getMessage(), [
                'dealId' => $this->deal->id,
                'exception' => $e
            ]);
        }
        if ($this->isCreate) {
            $this->publish();
        }
    }

    /**
     * @param SipuniSource $source
     *
     * @return void
     */
    public function importByChannel(SipuniSource $source): void
    {
        if (empty($this->deal->manager->sipuni_channels)) {
            return;
        }
        foreach ($this->deal->manager->sipuni_channels as $channel) {
            $calls = $source->importByChannel(
                $this->deal->created_at->clone()->startOfDay(),
                !empty($this->deal->paid_for) ? $this->deal->paid_for->clone()->endOfDay() : null,
                $channel
            );
            // Log::debug('[DealCallJob] calls' . PHP_EOL, $calls->toArray());
            $this->save($source, $calls);
        }
    }

    /**
     * @param SipuniSource $source
     *
     * @return void
     */
    public function importByAnswer(SipuniSource $source): void
    {
        if (empty($this->deal->manager->sipuni_name) || empty(empty($this->deal->manager->sipuni_short_number))) {
            return;
        }
        $calls = $source->importByAnswer(
            $this->deal->created_at->clone()->startOfDay(),
            $this->deal->created_at->clone()->endOfDay(),
            "{$this->deal->manager->sipuni_short_number} ({$this->deal->manager->sipuni_name})"
        );
        // Log::debug('[DealCallJob] calls' . PHP_EOL, $calls->toArray());
        $this->save($source, $calls);
    }

    /**
     * @param SipuniSource $source
     * @param Collection   $calls
     *
     * @return void
     */
    private function save(SipuniSource $source, Collection $calls): void
    {
        /** @var SipuniExportDto $dto */
        foreach ($calls as $dto) {
            if ($this->phones->search($dto->from) === false && $this->phones->search($dto->to) === false) {
                continue;
            }
            if (CrmDealSipuni::where('sipuni_id', $dto->sipuniId)->where('crm_deal_id', $this->deal->id)->first()) {
                continue;
            }
            $path = $source->record($dto->sipuniId, "deals/{$this->deal->id}/call");
            $call = CrmDealSipuni::create([
                'sipuni_id' => $dto->sipuniId,
                'crm_deal_id' => $this->deal->id,
                'type' => $dto->type,
                'status' => $dto->status,
                'date' => $dto->date,
                'scheme' => $dto->scheme,
                'from' => $dto->from,
                'to' => $dto->to,
                'to_answer' => $dto->toAnswer,
                'call_duration' => $dto->callDuration,
                'conversation_duration' => $dto->conversationDuration,
                'response_time' => $dto->responseTime,
                'label' => $dto->label,
                'initiator' => $dto->initiator,
                'path' => $path,
                'is_new_client' => $dto->isNewClient,
            ]);

//            Log::debug('[DealCallJob] saved' . PHP_EOL, [
//                'call' => $call
//            ]);

            $this->isCreate = true;
        }
    }

    /**
     * Отправка сокета
     *
     * @return void
     */
    private function publish(): void
    {
        try {
            $centrifugo = new Centrifugo($this->centrifugoConfig);
            $centrifugo->publish("fkc:deal-{$this->deal->id}", [
                'action' => 'deal/loadDealCalls',
                'data' => $this->deal->id,
            ]);
            Log::debug("Отправлен ws: fkc:deal-{$this->deal->id}" . PHP_EOL);
        } catch (Throwable $exception) {
            Log::error("Ошибка отправки ws: fkc:deal-{$this->deal->id}" . PHP_EOL . $exception->getMessage(), [
                'exception' => $exception
            ]);
        }
    }

    /**
     * @param Exception|null $e
     *
     * @return void
     */
    public function failed(Exception $e = null): void
    {
        Log::error('[DealCallJob] FAILED: ' . $e->getMessage() . PHP_EOL, [
            'e' => $e
        ]);
    }
}
