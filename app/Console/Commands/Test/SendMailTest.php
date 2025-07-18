<?php

namespace App\Console\Commands\Test;

use App\Models\User;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Notifications\NewTaskNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendMailTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send-mail-test';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $user = User::where('email', 'leliaoff@ya.ru')->first();
        if (!$user) {
            $this->error('Пользователь не найден');
            return;
        }
        $task = Task::first();
        if (!$task) {
            $this->error('Задача не найдена');
            return;
        }
        $user->notify(new NewTaskNotification($task));
        $this->line('Письмо отправлено');
    }
}
