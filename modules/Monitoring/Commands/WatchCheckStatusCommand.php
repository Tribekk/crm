<?php

namespace Modules\Monitoring\Commands;

use Carbon\Carbon;
use App\Helpers\TimeDebug;
use Illuminate\Console\Command;
use Modules\Monitoring\Service\Handlers\RedisCheck;
use Modules\Monitoring\Service\Handlers\MailerCheck;
use Modules\Monitoring\Service\Handlers\EisApiCheck;
use Modules\Monitoring\Service\Handlers\KonturCheck;
use Modules\Monitoring\Service\Handlers\DadataCheck;
use Modules\Monitoring\Service\Handlers\DatabaseCheck;
use Modules\Monitoring\Service\Handlers\AppCachedCheck;
use Modules\Monitoring\Service\Handlers\DebugModeCheck;
use Modules\Monitoring\Service\Handlers\MigrationCheck;
use Modules\Monitoring\Service\Handlers\CryptoProCheck;
use Modules\Monitoring\Service\Handlers\DiskMemoryCheck;
use Modules\Monitoring\Service\Handlers\CertificateCheck;
use Modules\Monitoring\Service\Handlers\ServiceStateEnum;
use Modules\Telegram\Logger\Template\ServiceStateTemplate;
use Modules\Telegram\Logger\Template\WatchServiceStateTemplate;

class WatchCheckStatusCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'state:watch';
    
    /**
     * @var string
     */
    protected $description = 'Проверка сервисов на работоспособность';
    
    private array $report = [];
    
    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->line('Запускаем');
        
        $startDate = Carbon::now()->format('d.m.Y H:i:s');
        TimeDebug::getInstance();
    
    
        $this->report['result']['disk'] = DiskMemoryCheck::handle(99);
        $this->report['result']['migrations'] = MigrationCheck::handle();
        $this->report['result']['eisApi'] = EisApiCheck::handle();
        $this->report['result']['db'] = DatabaseCheck::handle();
        $this->report['result']['kontur'] = KonturCheck::handle();
        $this->report['result']['redis'] = RedisCheck::handle();
        
        
        $this->report['result'] = collect($this->report['result'])->filter(function ($item) {
            return $item['status'] === ServiceStateEnum::STATUS_ERROR;
        })->toArray();
        
        $this->report['time'] = TimeDebug::getActualTime();
        $this->report['startAt'] = $startDate;
        $countErrors = count($this->report['result']);
        $this->report['countErrors'] = $countErrors;
        $this->report['status'] = $countErrors > 0 ? ServiceStateEnum::STATUS_ERROR : ServiceStateEnum::STATUS_OK;
    
        $this->printReport();
        
        if ($countErrors === 0){
            return Command::SUCCESS;
        }
        WatchServiceStateTemplate::handle($this->report);
        
        if ($countErrors > 0) {
            return Command::FAILURE;
        }
        return Command::SUCCESS;
    }
    
    private function printReport()
    {
        $this->line('⚠️ *Мониторинг системы*');
        $this->newLine();
        
        $this->line('Обнаружено ' . $this->report['countErrors'] . ' ошибок');
        
        $this->newLine();
        
        foreach ($this->report['result'] as $key => $item) {
            $this->newLine();
            $this->line($item['title'] . ' ' . ($item['status'] === ServiceStateEnum::STATUS_OK ? '✅' : '⛔️'));
            
            if ($item['status'] === ServiceStateEnum::STATUS_ERROR && isset($item['items'])) {
                foreach ($item['items'] as $subitem) {
                    $this->line($subitem['title'] . ' ' . ($subitem['status'] === ServiceStateEnum::STATUS_OK ? '✅' : '⛔️'));
                }
            }
        }
    }
}
