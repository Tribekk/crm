<?php

namespace App\Service\Bid\Documents;

use App\Models\Bids\Bid;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;
use App\Service\Document\DocumentService;
use App\Service\Documents\DocumentAbstract;
use App\Service\Bid\PackageOfDocuments\Document;
use App\Service\Document\Generate\Bid\BidWordDocumentGenerateServiceFactory;
use App\Service\Document\Generate\Bid\BidWordDocumentGenerateServiceAbstract;

/**
 * Class AbstractBidDocument
 *
 * @package App\Service\Documents\Agents
 */
abstract class AbstractBidDocument extends DocumentAbstract
{
    /** @var \App\Models\Bids\Bid  */
    protected Bid $bid;

    /** @var \App\Service\Bid\PackageOfDocuments\Document */
    protected Document $document;

    /** @var \PhpOffice\PhpWord\TemplateProcessor */
    protected TemplateProcessor $templateProcessor;

    /**
     * @var BidWordDocumentGenerateServiceAbstract
     */
    protected BidWordDocumentGenerateServiceAbstract $service;

    /**
     * AbstractBidDocument constructor.
     *
     * @param \App\Models\Bids\Bid                      $bid
     * @param \App\Service\Bid\PackageOfDocuments\Document $document
     *
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     */
    public function __construct(Bid $bid, Document $document)
    {
        parent::__construct();
        $this->bid = $bid;
        $this->document = $document;
        $this->disk->makeDirectory("bids/{$this->bid->id}");
        $this->path = "bids/{$this->bid->id}/client/{$this->document->name}.{$this->getFormat()}";
        $this->initTemplateProcessor();
        $this->service = BidWordDocumentGenerateServiceFactory::getInstance($this->templateProcessor, $this->bid);

        $this->disk->makeDirectory('bids/' . $this->bid->id);
        $this->disk->makeDirectory('bids/' . $this->bid->id . '/client');
    }

    /**
     * @return self
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     */
    protected function initTemplateProcessor(): self
    {
        $this->templateProcessor = new TemplateProcessor($this->getTemplate());

        return $this;
    }

    /**
     * Сохранить
     *
     * @param boolean $temp
     *
     * @return \App\Service\Documents\DocumentAbstract
     */
    public function save(bool $temp = false): DocumentAbstract
    {
        $this->templateProcessor->saveAs($this->getFullPath());
        DocumentService::createOrUpdate($this->bid, [
            'name' => $this->document->name,
            'title' => $this->document->title,
            'path' => $this->getPath(),
        ]);
        return $this;
    }

    /**
     * Путь к шаблону
     *
     * @return string
     */
    public function getTemplate(): string
    {
        return Storage::disk('templates')->path("bids_templates/{$this->document->name}.{$this->getFormat()}");
    }

    /**
     * Имя файла
     *
     * @return string
     */
    public function getFileName(): string
    {
        return "{$this->document->name}.{$this->getFormat()}";
    }

    /**
     * Путь к файлу (полный)
     *
     * @return string
     */
    public function getFullPath(): string
    {
        return $this->disk->path($this->path);
    }

    /**
     * Получить путь к файлу
     *
     * @return string
     */
    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * Получить путь
     *
     * @param null|array $attr
     *
     * @return null|string
     */
    public function get(?array $attr): ?string
    {
        return $this->getPath();
    }

    /**
     * @return string
     */
    public function getFormat(): string
    {
        return $this->document->extension;
    }

}
