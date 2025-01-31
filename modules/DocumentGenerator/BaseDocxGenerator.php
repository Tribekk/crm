<?php

namespace Modules\DocumentGenerator;

use App\Enums\ExtensionEnum;
use App\Models\DocumentGenerator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;
use PhpOffice\PhpWord\TemplateProcessor;

class BaseDocxGenerator extends AbstractGenerator
{
    protected TemplateProcessor $templateProcessor;

    /** @var array Поля шаблона */
    protected array $fields = [];

    /** @var array Блоки шаблона */
    protected array $blocks = [];

    protected BaseFieldMapper $fieldMapper;

    /**
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     */
    public function __construct(
        protected DocumentGenerator $documentGenerator
    )
    {
        parent::__construct($documentGenerator);
        $this->templateProcessor = new CustomerTemplateProcessor(Storage::disk('local')->path($documentGenerator->template));
        $this->variablesInitialization();
        $this->fieldMapper = new BaseFieldMapper();
    }

    /**
     * Получить все переменные шаблона
     *
     * @return void
     */
    private function variablesInitialization(): void
    {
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
     * @return self
     */
    public function generate(): static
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
        // ini_set("pcre.backtrack_limit", 1000000000);
        $blockReplacements = $this->fieldMapper->getBlock($block);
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
        $this->templateProcessor->setValue($field, $this->fieldMapper->getField($field));
    }

    /**
     * @param string $directory
     *
     * @return $this
     */
    public function save(string $directory): static
    {
        $this->path = $directory . '/' . $this->filename();
        Storage::disk('local')->makeDirectory($directory);
        $this->templateProcessor->saveAs(Storage::disk('local')->path($this->path));
        return $this;
    }

    public static function getExtension(): ExtensionEnum
    {
        return ExtensionEnum::DOCX;
    }

    /**
     * @return string
     */
    public function filename(): string
    {
        $dt = Carbon::now()->format('Y-m-d H-i-s');
        return "{$this->documentGenerator->document->title} [{$this->documentGenerator->title}] {$dt}"
            . '.' . $this::getExtension()->value;
    }
}
