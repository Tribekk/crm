<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UserPasswordGenerate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user-password-generate {email}';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $email = explode(',', $email);
        $users = User::whereIn('email', $email)->get();
        $result = [];
        foreach ($users as $user) {
            $password = Str::password(16);
            $user->password = Hash::make($password);
            $user->save();
            $result[] = [
                'email' => $user->email,
                'password' => $password,
            ];
            $this->line($user->fio);
            $this->line($user->email);
            $this->line($password);
            $this->newLine();
        }
        Log::info('Сгенерированы новые пароли для пользователей: ' . PHP_EOL, $result);
    }
}
