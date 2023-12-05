<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;


use App\Models\AgentUser;
use Illuminate\Support\Facades\Storage;
use App\Service\Documents\DocumentAbstract;
use App\Service\Agent\PackageOfDocuments\Documents\AbstractAgentDocument;

/**
 * Class AgentDigestDocument
 *
 * @package App\Service\Agent\PackageOfDocuments\Documents\Catalog
 */
class AgentDigestDocument extends AbstractAgentDocument
{
    /**
     * @var string
     */
    protected string $name = 'digest_agent';

    /**
     * @var string
     */
    protected string $title = 'Сборник условий выплаты агентского вознаграждения';

    /**
     * @var string
     */
    protected string $format = 'pdf';

    /**
     * AgentDigestDocument constructor.
     *
     * @param \App\Models\AgentUser $agent
     */
    public function __construct(AgentUser $agent)
    {
        parent::__construct($agent);
        $this->disk = Storage::disk('docs');
    }

    /**
     * Получить документ
     *
     * @param null $attr
     *
     * @return string
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function get($attr = null): string
    {
        return $this->disk->get($this->getPath());
    }

    /**
     * @return string
     */
    public function getPath(): string
    {
        return 'digest.pdf';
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
        return 'digest.pdf';
    }
}
