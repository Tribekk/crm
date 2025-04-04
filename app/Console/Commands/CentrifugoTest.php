<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Service\Broadcast\BroadcastCentrifugoService;
use Illuminate\Console\Command;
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
        $user = User::where('email', 'leliaoff@ya.ru')->first();
        if (!$user) {
            return;
        }
        try {
            $centrifugo = new Centrifugo();
            $centrifugo->publish("yobox:user-{$user->id}", ['action' => 'centrifugoTest']);
            $this->info("Отправлен ws: yobox:user-{$user->id}");
            $centrifugoService = new BroadcastCentrifugoService();
            $centrifugoService->sendPrivateToFront($user->id, ['action' => 'centrifugoTest']);
            $this->info("Отправлен ws через BroadcastCentrifugoService: yobox:user-{$user->id}");
        } catch (Throwable $exception) {
            $this->warn("Ошибка отправки ws: yobox:user-{$user->id}");
            $this->warn($exception->getMessage());
            Log::error("Ошибка отправки ws: yobox:user-{$user->id}" . PHP_EOL . $exception->getMessage(), [
                'exception' => $exception
            ]);
        }
    }
}
