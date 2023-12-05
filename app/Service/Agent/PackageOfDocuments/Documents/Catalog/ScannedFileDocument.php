<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;

use App\Models\AgentUser;
use App\Service\Documents\DocumentAbstract;
use App\Service\Agent\PackageOfDocuments\Document;
use App\Service\Agent\PackageOfDocuments\Documents\AbstractAgentDocument;
use Illuminate\Contracts\Filesystem\FileNotFoundException;

/**
 * Class ScannedFileDocument
 *
 * @package App\Service\Agent\PackageOfDocuments\Documents\Catalog
 */
class ScannedFileDocument extends AbstractAgentDocument
{
    /**
     * @var string
     */
    protected string $name = '';

    /**
     * @var string
     */
    protected string $title = '';

    /**
     * @var string
     */
    protected string $format = '';

    /**
     * ScannedFileDocument constructor.
     *
     * @param AgentUser $agent
     * @param Document $document
     */
    public function __construct(AgentUser $agent, Document $document)
    {
        parent::__construct($agent);
        $this->name = $document->name;
        $this->title = $document->title;
        $this->path = "agents/{$this->agent->id}/{$agent->{$this->name}}";
        $this->format = \File::extension($this->disk->path($this->path));
    }

    /**
     * Получить отсканированный документ
     *
     * @param null $attr
     *
     * @return string
     */
    public function get($attr = null)
    {
        // Если требуется подписанный документ
        if ($attr['signed'] === true) {
            $this->path = "agents/{$this->agent->id}/agent_{$this->agent->{$this->name}}.sig";
        }
        if ($this->disk->exists($this->path)) {
            return $this->disk->path($this->path);
        }
        return false;
    }

    /**
     * Генерация документа
     *
     * @return \App\Service\Documents\DocumentAbstract
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function generate(): DocumentAbstract
    {
        throw new FileNotFoundException("Документ {$this->title} невозможно сгенерировать");
    }

    /**
     * Сохранить документ
     *
     * @param false $temp
     *
     * @return \App\Service\Documents\DocumentAbstract
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function save($temp = false): DocumentAbstract
    {
        throw new FileNotFoundException("Документ {$this->title} невозможно сгенерировать");
    }
}
