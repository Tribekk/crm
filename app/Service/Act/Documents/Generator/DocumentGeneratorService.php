<?php

namespace App\Service\Act\Documents\Generator;

use App\Models\Acts\Act;
use App\Models\AgentUser;
use App\Service\Act\AgentDataSource;
use App\Service\Act\Documents\ActDocumentHelper;
use App\Service\Act\Documents\FileDocumentService;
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

    /** @var AgentDataSource Данные агента */
    protected AgentDataSource $dataSource;

    /** @var AgentUser Агент */
    protected AgentUser $agentUser;

    /** @var Act Документ */
    protected Act $agentAct;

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
     * @param Act $agentAct
     */
    public function __construct(Act $agentAct, AgentDataSource $dataSource)
    {
        $this->agentAct = $agentAct;
        $this->agentUser = $agentAct->agent;
        $this->dataSource = $dataSource;
        $this->template = $this->getTemplate();
        $this->path = ActDocumentHelper::getPathByFilename($this->agentUser, $this->getFileName() . '.' . self::EXTENSION);
        $this->fieldsMap = new FieldsMapService($agentAct, $dataSource);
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
     * @param string $field
     *
     * @return void
     */
    private function setField(string $field): void
    {
        $this->templateProcessor->setValue($field, $this->fieldsMap->getField($field));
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
     * Сохранить сгенерированный документ
     *
     * @return DocumentGeneratorService
     */
    public function save(): DocumentGeneratorService
    {
        Storage::disk('local')->makeDirectory(File::dirname($this->path));
        $this->templateProcessor->saveAs(Storage::disk('local')->path($this->path));
        FileDocumentService::create($this->agentAct, $this->path, $this->getFileName());
        return $this;
    }

    /**
     * Получить шаблон акта
     *
     * @return string
     */
    private function getFileName(): string
    {
        return strtr(
            'Акт за %date (%name)',
            [
                '%name' => $this->agentUser->user->fio,
                '%date' => $this->agentAct->date->translatedFormat('F Y'),
            ]
        );
    }

    /**
     * Получить шаблон акта
     *
     * @return string
     */
    private function getTemplate(): string
    {
        return 'templates/agent_act.docx';
    }
}
