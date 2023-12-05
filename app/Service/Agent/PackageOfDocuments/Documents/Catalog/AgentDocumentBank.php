<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;


use App\Models\AgentUser;
use Illuminate\Support\Facades\Storage;
use App\Service\Documents\DocumentAbstract;
use App\Service\Agent\PackageOfDocuments\Documents\AbstractAgentDocument;

/**
 * Class AgentDocumentBank
 *
 * @package App\Service\Agent\PackageOfDocuments\Documents\Catalog
 */
class AgentDocumentBank extends AbstractAgentDocument
{
    /**
     * @var string
     */
    protected string $name = 'agent_document_bank';

    /**
     * @var string
     */
    protected string $title = 'Правила Банка';

    /**
     * @var string
     */
    protected string $format = 'docx';

    /**
     * AgentDocumentBank constructor.
     *
     * @param AgentUser $agent
     */
    public function __construct(AgentUser $agent)
    {
        parent::__construct($agent);
        $this->path = "agents/{$this->agent->id}/{$this->name}.{$this->format}";
    }

    /**
     * Получить документ
     *
     * @param null $attr
     *
     * @return string
     */
    public function get($attr = null)
    {
        if (Storage::disk('templates')->exists($this->path)) {
            return Storage::disk('templates')->path($this->path);
        }
        return false;
    }

    /**
     * Генерация документа
     *
     * @return DocumentAbstract
     */
    public function generate(): DocumentAbstract
    {
        if (!Storage::disk('templates')->exists('agent_templates/bank.docx')) {
            return $this;
        }
        \File::copy(Storage::disk('templates')->path('agent_templates/bank.docx'), (Storage::disk('local')->path($this->path)));
        return $this;
    }

    /**
     * Сохранить документ
     *
     * @param false $temp
     *
     * @return DocumentAbstract
     */
    public function save($temp = false): DocumentAbstract
    {
        return $this;
    }
}
