<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Service\User\UserProductionRateService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserProductionRate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user-production-rate';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $service = new UserProductionRateService();
        $year = Carbon::now()->year;
        $users = DB::select("SELECT id FROM users
            WHERE id NOT IN (SELECT user_id FROM user_production_rates WHERE year = ?)", [$year]);
        /** @var User $user */
        foreach ($users as $user) {
            $service->addYear(User::find($user->id), $year);
        }
        Log::debug("Была сгенерирована сетка месячных норм на $year год");
    }
}
