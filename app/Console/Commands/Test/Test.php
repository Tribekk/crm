<?php

namespace App\Console\Commands\Test;

use App\Models\User;
use App\Modules\Crm\Models\CrmDealSipuni;
use Illuminate\Console\Command;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test-case';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $calls = CrmDealSipuni::all();
        $count = count($calls);
        foreach ($calls as $i => $call) {
            $fromUser = User::where('sipuni_short_number', $call->from)->first();
            $toUser = User::where('sipuni_short_number', $call->to)->first();
            $call->from_id = $fromUser ? $fromUser->id : null;
            $call->to_id = $toUser ? $toUser->id : null;
            $call->save();
            $this->line(($i + 1) . ' из ' . $count);
        }
    }
}
