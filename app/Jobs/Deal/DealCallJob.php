<?php

namespace App\Jobs\Deal;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealMail;
use App\Modules\Crm\Models\CrmDealMailAttachment;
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
use Modules\Imap\Source\Dto\ImapAttachmentDto;
use Modules\Imap\Source\Dto\ImapConfigDto;
use Modules\Imap\Source\Dto\ImapFilterDto;
use Modules\Imap\Source\Dto\ImapImportDto;
use Modules\Imap\Source\ImapSource;
use Modules\Sipuni\Source\Dto\SipuniExportDto;
use Modules\Sipuni\Source\Dto\SipuniExportRequest;
use Modules\Sipuni\Source\SipuniSource;
use Opekunov\Centrifugo\Centrifugo;
use Throwable;
use Webklex\PHPIMAP\Exceptions\AuthFailedException;
use Webklex\PHPIMAP\Exceptions\ConnectionFailedException;
use Webklex\PHPIMAP\Exceptions\FolderFetchingException;
use Webklex\PHPIMAP\Exceptions\GetMessagesFailedException;
use Webklex\PHPIMAP\Exceptions\ImapBadRequestException;
use Webklex\PHPIMAP\Exceptions\ImapServerErrorException;
use Webklex\PHPIMAP\Exceptions\ResponseException;
use Webklex\PHPIMAP\Exceptions\RuntimeException;

class DealCallJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 1800;

    private bool $isCreate = false;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly CrmDeal $deal,
        private readonly Collection $phones,
        protected array $config
    )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $lastRequest = Cache::get('CALL_LAST_SYNC:' . $this->deal->manager_user_id);
//        if ($lastRequest && Carbon::now()->diffInMinutes($lastRequest) < 10) {
//            return;
//        }
        Cache::set('CALL_LAST_SYNC:' . $this->deal->manager_user_id, Carbon::now());

        if (empty($this->deal->manager->sipuni_number ?? null)) {
            return;
        }

        $source = new SipuniSource();
        Log::debug('[DealCallJob] start' . PHP_EOL, [
            'dealId' => $this->deal->id,
        ]);
        try {
            $this->import($source);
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
    public function import(SipuniSource $source): void
    {
        $request = new SipuniExportRequest(
            $this->config['user'],
            $this->config['secret'],
            $this->deal->manager->sipuni_number,
            $this->deal->created_at->startOfDay(),
            $this->deal->paid_for ? $this->deal->paid_for->endOfDay() : null
        );
        $calls = $source->import($request);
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
            $path = $source->record(
                $dto->sipuniId,
                $this->config['user'],
                $this->config['secret'],
                "deals/{$this->deal->id}/call"
            );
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

            Log::debug('[DealCallJob] save mail' . PHP_EOL, [
                'call' => $call
            ]);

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
            $centrifugo = new Centrifugo($this->config);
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
