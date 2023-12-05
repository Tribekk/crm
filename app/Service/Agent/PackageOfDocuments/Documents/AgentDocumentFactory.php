<?php

namespace App\Service\Agent\PackageOfDocuments\Documents;

use App\Exceptions\DocumentNotDefined;
use App\Service\Documents\DocumentAbstract;
use App\Service\Agent\PackageOfDocuments\AgentDocument;
use App\Service\Agent\PackageOfDocuments\Documents\Catalog\StatementDocument;
use App\Service\Agent\PackageOfDocuments\Documents\Catalog\ScannedFileDocument;
use App\Service\Agent\PackageOfDocuments\Documents\Catalog\RegulationsFileDocument;

class AgentDocumentFactory
{
    private $agent;

    /**
     * AgentDocumentFactory constructor.
     *
     * @param \App\Models\AgentUser $agent
     */
    public function __construct($agent)
    {
        $this->agent = $agent;
    }

    /**
     * @param string $documentName Название документа
     *
     * @return \App\Service\Documents\DocumentAbstract
     * @throws \Exception
     */
    public function getDocument($documentName): DocumentAbstract
    {
        return match ($documentName) {
            'ogrn_file' => new ScannedFileDocument($this->agent, AgentDocument::ogrnFile()),
            'inn_file' => new ScannedFileDocument($this->agent, AgentDocument::innFile()),
            'passport_file' => new ScannedFileDocument($this->agent, AgentDocument::passportFile()),
            'statement_file' => new StatementDocument($this->agent),
            'regulations_file' => new RegulationsFileDocument($this->agent),
            default => throw new DocumentNotDefined(),
        };
    }
}
