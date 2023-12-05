<?php

namespace App\Service\Bid\Documents\Catalog;

use App\Service\Bid\Documents\AbstractBidDocument;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use App\Service\Documents\DocumentAbstract;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;
use PhpOffice\PhpWord\TemplateProcessor;

/**
 * Class ConsentPersonalData
 *
 * @package App\Service\Documents\Agents\Catalog\AgentScore
 */
class ConsentPersonalData extends AbstractBidDocument
{
    /**
     * @var string
     */
    protected string $format = 'pdf';

    /**
     * @return ConsentPersonalData
     *
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     */
    protected function initTemplateProcessor(): self
    {
        $path = Storage::disk('templates')->path("bids_templates/{$this->document->name}.docx");
        if (!Storage::disk('templates')->exists($path)) {
            Log::warning("Не найден шаблон документа: {$path}");
            return $this;
        }
        $this->templateProcessor = new TemplateProcessor($path);

        return $this;
    }

    /**
     * Сгенерировать
     *
     * @return \App\Service\Documents\DocumentAbstract
     *
     */
    public function generate(): DocumentAbstract
    {
        $this->service->setCurrentDate();
        $this->service->setEntityName();
        $this->service->setEntityData();
        $this->service->setEntityAddress();
        $this->service->setEntityDirector();
        $this->service->setBidAgentData();
        return $this;
    }

    /**
     * @param bool $temp
     *
     * @return \App\Service\Documents\DocumentAbstract
     * @throws \Throwable
     */
    public function save(bool $temp = false): DocumentAbstract
    {
        $docxRealPath = sprintf('%s/%s.docx', File::dirname($this->getFullPath()), File::name($this->getPath()));
        $docxPath = sprintf('%s/%s.docx', File::dirname($this->getPath()), File::name($this->getPath()));

        $this->templateProcessor->saveAs($docxRealPath);

        try {
            $converter = new DocxToPdfConverter($this->disk);
            $converter->convert($docxPath, $this->getPath());
            DocumentService::createOrUpdate($this->bid, [
                'name' => $this->document->name,
                'title' => $this->document->title,
                'path' => $this->getPath(),
            ]);
        } catch (\Throwable $e) {
            Log::error(
                'Заявка ' . $this->bid->id . '. Ошибка генерации pdf для документа ' . $this->document->name .
                '. ' . $e->getMessage() . PHP_EOL . $e
            );
        }

        return $this;
    }

    /**
     * @return string
     */
    public function getFormat(): string
    {
        return $this->format;
    }
}
