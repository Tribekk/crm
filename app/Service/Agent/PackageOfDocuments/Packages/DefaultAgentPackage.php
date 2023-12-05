<?php

namespace App\Service\Agent\PackageOfDocuments\Packages;

use App\Service\Agent\PackageOfDocuments\AgentDocument;

class DefaultAgentPackage extends AbstractAgentPackage
{
    /**
     * Сделать пакет докумнетов Агента.
     *
     * @return array|mixed
     */
    public function make()
    {
        $package = [
            AgentDocument::regulationsFile(),
            AgentDocument::innFile(),
            AgentDocument::ogrnFile(),
            AgentDocument::passportFile([ 'title' => 'Копия паспорта единоличного исполнительного органа либо иного лица, уполномоченного  на заключение сделки' ]),
            AgentDocument::statementFile(),
        ];
        if ($this->agent->isIP()) {
            $package = [
                AgentDocument::regulationsFile(),
                AgentDocument::innFile(),
                AgentDocument::ogrnFile([ 'title' => 'Скан свидетельства ОГРН' ]),
                AgentDocument::passportFile([ 'title' => 'Копия паспорта индивидуального предпринимателя' ]),
                AgentDocument::statementFile(),
            ];
        }

        return $package;
    }
}
