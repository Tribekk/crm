<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;


use App\Models\AgentUser;
use App\Source\Kontur\KonturSource;
use App\Service\Documents\DocumentAbstract;
use App\Service\Agent\PackageOfDocuments\Documents\AbstractAgentDocument;

/**
 * Class ExtractFileDocument
 *
 * @package App\Service\Agent\PackageOfDocuments\Documents\Catalog
 */
class ExtractFileDocument extends AbstractAgentDocument
{
    /**
     * @var string
     */
    protected string $name = 'extract';

    /**
     * @var string
     */
    protected string $title = 'Выписка из ЕГРЮЛ';

    /**
     * @var string
     */
    protected string $format = 'pdf';

    /**
     * ExtractFileDocument constructor.
     *
     * @param \App\Models\AgentUser $agent
     */
    public function __construct(AgentUser $agent)
    {
        parent::__construct($agent);
        $this->path = "agents/{$this->agent->id}/{$agent->entity_inn}.{$this->format}";
    }

    /**
     * Получить выписку из ЕГРЮЛ документ
     *
     * @param null $attr
     *
     * @return string
     */
    public function get($attr = null)
    {
        if (!$this->disk->exists($this->path)) {
            $this->generate();
        }
        return $this->disk->path($this->path);
    }

    /**
     * Генерация документа
     *
     * @return \App\Service\Documents\DocumentAbstract
     */
    public function generate(): DocumentAbstract
    {
        $path = KonturSource::saveExcerpt($this->agent->entity_inn);
        rename($path, $this->disk->path($this->path));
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
