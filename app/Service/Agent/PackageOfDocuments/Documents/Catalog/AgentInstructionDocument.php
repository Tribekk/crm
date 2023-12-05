<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;


use App\Models\AgentUser;
use Illuminate\Support\Facades\Storage;
use App\Service\Documents\DocumentAbstract;
use App\Service\Agent\PackageOfDocuments\Documents\AbstractAgentDocument;

/**
 * Class AgentInstructionDocument
 *
 * @package App\Service\Agent\PackageOfDocuments\Documents\Catalog
 */
class AgentInstructionDocument extends AbstractAgentDocument
{
    /**
     * @var string
     */
    protected string $name = 'agent_instruction';

    /**
     * @var string
     */
    protected string $title = 'Инструкция по работе с системой';

    /**
     * @var string
     */
    protected string $format = 'pdf';

    /**
     * AgentInstructionDocument constructor.
     *
     * @param \App\Models\AgentUser $agent
     */
    public function __construct(AgentUser $agent)
    {
        parent::__construct($agent);
        $this->path = "agent_templates/{$this->name}.{$this->format}";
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
}
