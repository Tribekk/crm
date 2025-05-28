<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class UserApiTokenGenerate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user-api-token-generate {email}';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $email = explode(',', $email);
        $users = User::whereIn('email', $email)->get();
        /** @var User $user */
        foreach ($users as $user) {
            $token = $user->createToken('access_token');
            $this->line($user->email . ': ' . $token->plainTextToken);
        }
    }
}
