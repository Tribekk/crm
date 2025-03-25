<?php

namespace App\Repository\Agent;

use App\Models\Agent;
use App\Repository\BaseAbstract;

/**
 * Class AgentRepository
 *
 * @package App\Repository\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AgentRepository extends BaseAbstract
{
    /**
     * AgentRepository constructor.
     *
     * @param Agent $agent
     */
    public function __construct(Agent $agent)
    {
        parent::__construct($agent);
    }
}
