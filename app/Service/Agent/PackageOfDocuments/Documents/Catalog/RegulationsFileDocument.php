<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;

use File;
use App\Models\AgentUser;
use App\Service\Documents\DocumentAbstract;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use App\Service\Agent\PackageOfDocuments\Documents\AbstractAgentDocument;

/**
 * Class RegulationsFileDocument
 *
 * @package App\Service\Documents\Agents\Catalog
 */
class RegulationsFileDocument extends AbstractAgentDocument
{
    /**
     * @var string
     */
    protected string $name = 'regulations_file';

    /**
     * @var string
     */
    protected string $title = 'Правила работы Интегратор';

    /**
     * @var string
     */
    protected string $format = 'pdf';

    /**
     * RegulationsFileDocument constructor.
     *
     * @param \App\Models\AgentUser $agent
     */
    public function __construct(AgentUser $agent)
    {
        parent::__construct($agent);
        $this->path = 'public/reglament.pdf';
        $this->format = File::extension($this->disk->path($this->path));
    }

    /**
     * Получить документ
     *
     * @param array|null $attr
     *
     * @return null|string
     */
    public function get($attr = null): ?string
    {
        if ($this->disk->exists($this->path)) {
            return $this->disk->path($this->path);
        }
        return null;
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
     * @param boolean $temp
     *
     * @return \App\Service\Documents\DocumentAbstract
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function save($temp = false): DocumentAbstract
    {
        throw new FileNotFoundException("Документ {$this->title} невозможно сгенерировать");
    }
}
