<?php

namespace App\Service\Agent\PackageOfDocuments;

use App\Models\AgentUser;

class AgentPackageDocuments
{
    /**
     * Получить пакет документов для Агента
     *
     * @param \App\Models\AgentUser $agent
     *
     * @return \App\Service\Agent\PackageOfDocuments\CollectionAgentDocuments
     * @throws \Exception
     */
    public static function get(AgentUser $agent): CollectionAgentDocuments
    {
        return AgentPackageFactory::createPackage($agent);
    }
}
