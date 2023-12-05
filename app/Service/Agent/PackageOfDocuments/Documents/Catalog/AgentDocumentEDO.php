<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;


use App\Models\AgentUser;
use Illuminate\Support\Facades\Storage;
use App\Service\Documents\DocumentAbstract;
use App\Service\Agent\PackageOfDocuments\Documents\AbstractAgentDocument;

/**
 * Class AgentDocumentEDO
 *
 * @package App\Service\Agent\PackageOfDocuments\Documents\Catalog
 */
class AgentDocumentEDO extends AbstractAgentDocument
{
    /**
     * @var string
     */
    protected string $name = 'agent_document_edo';

    /**
     * @var string
     */
    protected string $title = 'Правила ЭДО';

    /**
     * @var string
     */
    protected string $format = 'docx';

    /**
     * AgentDocumentEDO constructor.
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
     * @return bool|string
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
        if (!Storage::disk('templates')->exists('agent_templates/edo.docx')) {
            return $this;
        }
        \File::copy(Storage::disk('templates')->path('agent_templates/edo.docx'), (Storage::disk('local')->path($this->path)));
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
