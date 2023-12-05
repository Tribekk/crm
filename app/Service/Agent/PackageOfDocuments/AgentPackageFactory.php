<?php

namespace App\Service\Agent\PackageOfDocuments;

use App\Models\AgentUser;
use App\Service\Agent\PackageOfDocuments\Packages\DefaultAgentPackage;

class AgentPackageFactory
{
    /**
     * Получить пакет документов Агента
     *
     * @param \App\Models\AgentUser $agent
     *
     * @return \App\Service\Agent\PackageOfDocuments\CollectionAgentDocuments
     * @throws \Exception
     */
    public static function createPackage(AgentUser $agent): CollectionAgentDocuments
    {
        return (new DefaultAgentPackage($agent))->getCollection();
    }

}
