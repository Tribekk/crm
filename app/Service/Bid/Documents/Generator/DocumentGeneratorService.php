<?php

namespace App\Service\Bid\Documents\Generator;

use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Models\Documents\BidOfferDocument;
use App\Service\Bid\Documents\BidDocumentHelper;
use App\Service\Bid\Documents\FileDocumentService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;
use PhpOffice\PhpWord\TemplateProcessor;

class DocumentGeneratorService
{
    /** @var string Расширение */
    private const EXTENSION = 'docx';

    /** @var Bid Заявка */
    protected Bid $bid;

    /** @var BidDocument Генерируемый документ */
    protected BidDocument $bidDocument;

    /** @var TemplateProcessor */
    protected TemplateProcessor $templateProcessor;

    /** @var string Шаблон для генерации */
    protected string $template;

    /** @var string Куда сохранить сгенерированный документ */
    protected string $path;

    private FieldsMapService $fieldsMap;

    /** @var array Поля шаблона */
    private array $fields;

    /** @var array Блоки шаблона */
    private array $blocks;

    /**
     * @param BidDocument|BidOfferDocument $bidDocument
     */
    public function __construct(BidDocument|BidOfferDocument $bidDocument)
    {
        $this->bid = $bidDocument->bid;
        $this->bidDocument = $bidDocument;
        $this->template = $bidDocument->documentPackage->template;
        $this->path = BidDocumentHelper::getPathByFilename(
            $bidDocument,
            $bidDocument->documentPackage->name . '.' . self::EXTENSION
        );
        $this->fieldsMap = new FieldsMapService($bidDocument->bid);
        try {
            $this->templateProcessor = new TemplateProcessor(Storage::disk('local')->path($this->template));
        } catch (CreateTemporaryFileException|CopyFileException $e) {
            Log::error("При генерации документа возникла ошибка: " . $e->getMessage() . PHP_EOL, [
                'template' => Storage::disk('local')->path($this->template),
            ]);
            return;
        }
        $this->variablesInitialization();
    }

    /**
     * Получить все переменные шаблона
     *
     * @return void
     */
    private function variablesInitialization(): void
    {
        $this->fields = [];
        $this->blocks = [];
        if (!in_array(File::extension($this->template), ['doc', 'docx'])) {
            return;
        }
        $variables = array_reverse($this->templateProcessor->getVariables());
        for ($i = 0; $i < count($variables); $i++) {
            if (strrpos($variables[$i], '/') === 0) {
                $block = substr($variables[$i], 1);
                $this->blocks[$block] = [];
                for ($i = $i + 1; $i < count($variables); $i++) {
                    if ($variables[$i] === $block) {
                        break;
                    }
                    $this->blocks[$block][] = $variables[$i];
                }
                continue;
            }
            $this->fields[] = $variables[$i];
        }
    }

    /**
     * Обработать все поля документа
     *
     * @return DocumentGeneratorService
     */
    public function generate(): DocumentGeneratorService
    {
        foreach ($this->blocks as $block => $fields) {
            $this->setBlock($block);
        }
        foreach ($this->fields as $field) {
            $this->setField($field);
        }
        return $this;
    }

    /**
     * @param string $block
     *
     * @return void
     */
    private function setBlock(string $block): void
    {
        $blockReplacements = $this->fieldsMap->getBlock($block);
        if (is_null($blockReplacements)) {
            $this->templateProcessor->cloneBlock($block, 0, true, true);
        } else {
            $this->templateProcessor->cloneBlock($block, 0, true, false, $blockReplacements);
        }
    }

    /**
     * @param string $field
     *
     * @return void
     */
    private function setField(string $field): void
    {
        $this->templateProcessor->setValue($field, $this->fieldsMap->getField($field));
    }

    /**
     * Сохранить сгенерированный документ
     *
     * @return DocumentGeneratorService
     */
    public function save(): DocumentGeneratorService
    {
        Storage::disk('local')->makeDirectory(File::dirname($this->path));
        $this->templateProcessor->saveAs(Storage::disk('local')->path($this->path));
        FileDocumentService::create($this->bidDocument, $this->path);
        return $this;
    }
}
