<?php
namespace App\Service\Act\Documents;

use App\Models\AgentUser;
use Illuminate\Support\Facades\Storage;
use App\Service\Documents\DocumentAbstract;

/**
 * Class AbstractAgentDocument
 *
 * @package App\Service\Documents\Agents
 */
abstract class AbstractAgentDocument extends DocumentAbstract
{
    /**
     * @var \App\Models\AgentUser
     */
    protected $agent;

    /**
     * AbstractAgentDocument constructor.
     *
     * @param AgentUser $agent
     */
    public function __construct(AgentUser $agent)
    {
        parent::__construct();
        $this->agent = $agent;
        $this->path = "agents/{$this->agent->id}/{$agent->inn}.{$this->format}";
        if (!Storage::disk('local')->exists("agents/{$agent->id}")) {
            Storage::disk('local')->makeDirectory("agents/{$agent->id}");
        }
    }
}
