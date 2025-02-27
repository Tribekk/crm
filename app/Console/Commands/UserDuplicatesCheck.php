<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UserDuplicatesCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user-duplicates-check';

    protected array $rules = [
        [
            'userId' => '0195468f-fd2b-7177-a33e-f157f4583715',
            'realId' => '019482c2-46f2-7371-a0ae-f10b265daac9'
        ],
        [
            'userId' => '01954691-4339-71f4-922f-ab38d8139063',
            'realId' => '019482c0-c117-7305-8403-0f3804c97a27'
        ],
        [
            'userId' => '01954693-c9a8-70dd-ba14-9f1956bf979a',
            'realId' => '019482c2-27eb-72b2-807e-98c974b84761'
        ],
    ];

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        foreach ($this->rules as $rule) {
            DB::update("UPDATE crm_deals SET manager_user_id = :realId WHERE manager_user_id = :userId;", $rule);
            DB::delete("DELETE FROM user_production_rates WHERE user_id = ?", [$rule['userId']]);
            DB::delete("DELETE FROM users WHERE id = ?", [$rule['userId']]);
        }
    }
}
