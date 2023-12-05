<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;


use App\Models\AgentUser;
use Illuminate\Support\Facades\Storage;
use App\Service\Documents\DocumentAbstract;
use App\Service\Agent\PackageOfDocuments\Documents\AbstractAgentDocument;

/**
 * Class AgentRulesDocument
 *
 * @package App\Service\Agent\PackageOfDocuments\Documents\Catalog
 */
class AgentRulesDocument extends AbstractAgentDocument
{
    /**
     * @var string
     */
    protected string $name = 'agent_rules';

    /**
     * @var string
     */
    protected string $title = 'Правила присоединения';

    /**
     * @var string
     */
    protected string $format = 'pdf';

    /**
     * AgentRulesDocument constructor.
     *
     * @param \App\Models\AgentUser $agent
     */
    public function __construct(AgentUser $agent)
    {
        parent::__construct($agent);
        $this->disk = Storage::disk('templates');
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
        return $this->disk->get($this->getPath());
    }

    /**
     * @return string
     */
    public function getPath(): string
    {
        return 'agent_templates/agent_rules.pdf';
    }
    /**
     * Генерация документа
     *
     * @return \App\Service\Documents\DocumentAbstract
     */
    public function generate(): DocumentAbstract
    {
        return $this;
    }

    /**
     * Сохранить документ
     *
     * @param false $temp
     *
     * @return \App\Service\Documents\DocumentAbstract
     */
    public function save($temp = false): DocumentAbstract
    {
        return $this;
    }

    /**
     * @return string
     */
    public function getTemplatePath(): string
    {
        return 'agent_templates/agent_rules.docx';
    }
}
