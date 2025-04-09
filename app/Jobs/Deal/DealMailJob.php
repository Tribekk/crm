<?php

namespace App\Jobs\Deal;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealMail;
use App\Modules\Crm\Models\CrmDealMailAttachment;
use App\Service\Notification\NotificationService;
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

class DealMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 1800;

    private bool $isCreate = false;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly CrmDeal $deal,
        private readonly Collection $emails,
        protected ?array $config = null
    )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $lastRequest = Cache::get('EMAIL_LAST_SYNC:' . $this->deal->id);
        if ($lastRequest && Carbon::now()->diffInMinutes($lastRequest) < 10) {
            return;
        }
        Cache::set('EMAIL_LAST_SYNC:' . $this->deal->id, Carbon::now());

        ini_set('max_execution_time', 1800);
        $manager = $this->deal->manager;
        if (empty($manager->mailSetting ?? null) || $manager->mailSetting->isEmpty()) {
            return;
        }
        $source = new ImapSource(
            $manager->mailSetting->host,
            $manager->mailSetting->port,
            $manager->email,
            $manager->mailSetting->password
        );
        Log::debug('[DealMailJob] start' . PHP_EOL, [
            'dealId' => $this->deal->id,
            'emails' => $this->emails,
        ]);
        try {
            $this->import($source);
        } catch (AuthFailedException|ConnectionFailedException|FolderFetchingException|GetMessagesFailedException|ImapBadRequestException|ImapServerErrorException|ResponseException|RuntimeException $e) {
            Log::error("Ошибка экспорта email: " . $e->getMessage(), [
                'dealId' => $this->deal->id,
                'emails' => $this->emails,
                'exception' => $e
            ]);
        }
        if ($this->isCreate) {
            $this->publish();
        }
    }

    /**
     * @param ImapSource $source
     *
     * @return void
     * @throws AuthFailedException
     * @throws ConnectionFailedException
     * @throws FolderFetchingException
     * @throws GetMessagesFailedException
     * @throws ImapBadRequestException
     * @throws ImapServerErrorException
     * @throws ResponseException
     * @throws RuntimeException
     */
    public function import(ImapSource $source): void
    {
        foreach ($this->emails as $email) {
            $filter = new ImapFilterDto(
                $email,
                $this->deal->created_at->subDays(2)->startOfDay(),
                $this->deal->paid_for ? $this->deal->paid_for->addDays(2)->endOfDay() : null
            );
            $config = new ImapConfigDto("deals/{$this->deal->id}/email");
            $items = $source->importByFilter($filter, $config);
            $this->save($items);
        }
    }

    /**
     * @param Collection $items
     *
     * @return void
     */
    private function save(Collection $items): void
    {
        /** @var ImapImportDto $item */
        foreach ($items as $item) {
            if (CrmDealMail::where('mail_id', $item->id)->where('crm_deal_id', $this->deal->id)->first()) {
                continue;
            }
            $mail = CrmDealMail::create([
                'mail_id' => $item->id,
                'crm_deal_id' => $this->deal->id,
                'from' => $item->from,
                'to' => $item->to,
                'date' => $item->date,
                'subject' => $item->subject,
                'body' => $item->body,
            ]);
            Log::debug('[DealMailJob] save mail' . PHP_EOL, [
                'date' => $item->date,
                'from' => $item->from,
                'to' => $item->to,
                'subject' => $item->subject,
            ]);
            if ($item->attachments->isNotEmpty()) {
                /** @var ImapAttachmentDto $attachment */
                foreach ($item->attachments as $attachment) {
                    CrmDealMailAttachment::create([
                        'crm_deal_mail_id' => $mail->id,
                        'title' => $attachment->title,
                        'path' => $attachment->path,
                    ]);
                    Log::debug('[DealMailJob] save attachment' . PHP_EOL, [
                        'title' => $attachment->title,
                    ]);
                }
            }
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
                'action' => 'deal/loadDealMails',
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
        Log::error('[DealMailJob] FAILED: ' . $e->getMessage() . PHP_EOL, [
            'e' => $e
        ]);
    }
}
