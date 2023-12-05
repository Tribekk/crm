<?php

namespace App\Observers;

use App\Models\AgentUser;
use Illuminate\Support\Facades\Auth;

class AgentUserObserver
{
    /**
     * Handle events after all transactions are committed.
     *
     * @var bool
     */
    public $afterCommit = true;

    /**
     * Handle the Bid "created" event.
     *
     * @param \App\Models\AgentUser $agent
     *
     * @return void
     */
    public function created(AgentUser $agent)
    {
    }

    /**
     * Handle the Bid "updated" event.
     *
     * @param \App\Models\AgentUser $agent
     *
     * @return void
     */
    public function updated(AgentUser $agent)
    {
        $log = 'Редактирование информации агента';
        $event = 'update-agent';

        if ($agent->hasEventLogs()) {
            if ($agent->hasEvent('change-agent-manager')) {
                $log = 'Смена менеджера';
                $event = 'change-agent-manager';
            }
        }

        activity()
            ->causedBy(Auth::user())
            ->performedOn($agent)
            ->withProperties($agent->getChangesLogs())
            ->event($event)
            ->log($log);

        $agent->resetEvents();
    }

    /**
     * Handle the Bid "deleted" event.
     *
     * @param \App\Models\AgentUser $agent
     *
     * @return void
     */
    public function deleted(AgentUser $agent)
    {
        //
    }

    /**
     * Handle the Bid "restored" event.
     *
     * @param \App\Models\AgentUser $agent
     *
     * @return void
     */
    public function restored(AgentUser $agent)
    {
        //
    }

    /**
     * Handle the Bid "force deleted" event.
     *
     * @param \App\Models\AgentUser $agent
     *
     * @return void
     */
    public function forceDeleted(AgentUser $agent)
    {
        //
    }
}
