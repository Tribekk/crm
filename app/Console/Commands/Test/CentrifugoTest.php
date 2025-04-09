<?php

namespace App\Console\Commands\Test;

use App\Jobs\TestJob;
use App\Models\User;
use App\Service\Broadcast\BroadcastCentrifugoService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Opekunov\Centrifugo\Centrifugo;
use Throwable;

class CentrifugoTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'centrifugo-test';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Log::debug('[CentrifugoTest] START', [
            Config::get('broadcasting.connections.centrifugo')
        ]);

        $user = User::where('email', 'leliaoff@ya.ru')->first();
        if (!$user) {
            return;
        }
        try {
            $centrifugo = new Centrifugo();
            $centrifugo->publish("fkc:user-{$user->id}", ['action' => 'centrifugoTest']);
            $this->info("Отправлен ws: fkc:user-{$user->id}");
            $centrifugoService = new BroadcastCentrifugoService();
            $centrifugoService->sendPrivateToFront($user->id, ['action' => 'centrifugoTest']);
            $this->info("Отправлен ws через BroadcastCentrifugoService: fkc:user-{$user->id}");
        } catch (Throwable $exception) {
            $this->warn("Ошибка отправки ws: fkc:user-{$user->id}");
            $this->warn($exception->getMessage());
            Log::error("Ошибка отправки ws: fkc:user-{$user->id}" . PHP_EOL . $exception->getMessage(), [
                'exception' => $exception
            ]);
        }
        Log::debug('[TestJob] DISPATCH');
        TestJob::dispatch(Config::get('broadcasting.connections.centrifugo'));
    }
}
