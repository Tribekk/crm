<?php

namespace App\Service\Agent\PackageOfDocuments\Documents;

use App\Models\AgentUser;
use Illuminate\Support\Facades\Storage;
use App\Service\Documents\DocumentAbstract;

/**
 * Class AbstractAgentDocument
 *
 * @package App\Service\Agent\PackageOfDocuments\Documents
 */
abstract class AbstractAgentDocument extends DocumentAbstract
{
    /**
     * @var \App\Models\AgentUser
     */
    protected AgentUser $agent;

    /**
     * @var \Illuminate\Filesystem\FilesystemAdapter
     */
    protected $templateDisk = null;

    /**
     * AbstractAgentDocument constructor.
     *
     * @param AgentUser $agent
     */
    public function __construct(AgentUser $agent)
    {
        parent::__construct();
        $this->agent = $agent;
        $this->path = "agents/{$this->agent->id}/{$agent->entity_inn}.{$this->format}";
        if (!$this->disk->exists("agents/{$agent->id}")) {
            $this->disk->makeDirectory("agents/{$agent->id}");
        }
        $this->templateDisk = Storage::disk('templates');
    }

    /**
     * Путь до шаблона на основе которого генерится документ
     * По умолчанию возвращаем путь документа
     *
     * @return string
     */
    public function getTemplatePath(): string
    {
        return $this->getPath();
    }

    /**
     * @return string
     */
    public function getSignedPath(): string
    {
        return "agents/{$this->agent->id}/agent_{$this->agent->{$this->name}}.sig";
    }

    /**
     * @return string
     */
    public function getSignedFullPath(): string
    {
        return $this->disk->path($this->getSignedPath());
    }

    /**
     * @return string
     */
    public function getSignedFileName(): string
    {
        return $this->getFileName() . '.sig';
    }

    /**
     * Полный путь до шаблона документа
     *
     * @return string
     */
    public function getTemplateFullPath(): string
    {
        return $this->templateDisk->path($this->getTemplatePath());
    }
}
