<?php

namespace App\Service\Agent\PackageOfDocuments\Packages;

use App\Models\AgentUser;
use App\Service\Agent\PackageOfDocuments\CollectionAgentDocuments;

abstract class AbstractAgentPackage
{
    protected AgentUser $agent;

    /**
     * AbstractAgentPackage constructor.
     *
     * @param \App\Models\AgentUser $agent
     */
    public function __construct(AgentUser $agent)
    {
        $this->agent  = $agent;
    }

    /** @return mixed */
    abstract public function make();

    /**
     * Получить коллекцию документов входящих в текущий пакет.
     *
     * @return CollectionAgentDocuments
     * @throws \Exception
     */
    public function getCollection(): CollectionAgentDocuments
    {
        $package = $this->make();
        return new CollectionAgentDocuments($this->agent, $package);
    }

}
