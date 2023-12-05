<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;

use Carbon\Carbon;
use App\Formatters;
use App\Helpers\Helper;
use App\Models\AgentAct;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;
use App\Service\Documents\Fields\AgentFields;
use App\Service\Documents\Fields\AgentActFields;

/**
 * Class AgentScoreReport
 *
 * @package App\Service\Agent\PackageOfDocuments\Documents\Catalog\AgentScore
 */
class AgentScoreDocument
{
    use Formatters, AgentFields, AgentActFields;

    /**
     * @var \App\Models\Agent
     */
    protected $agent;

    /**
     * @var \App\Models\AgentAct
     */
    protected $agentAct;

    /**
     * @var string
     */
    protected $templateDoc = 'score.docx';

    /**
     * @var TemplateProcessor
     */
    protected TemplateProcessor $templateProcessor;

    /**
     * @var string|null
     */
    protected ?string $fileName = null;

    /**
     * @var string
     */
    protected $directory;

    /**
     * AgentScoreReport constructor.
     *
     * @param \App\Models\AgentAct $agentAct
     */
    public function __construct(AgentAct $agentAct)
    {
        $this->agentAct = $agentAct;
        $this->agent = $agentAct->agent;
        $this->directory = "agents/{$this->agent->id}/";
        if (!Storage::disk('local')->exists($this->directory)) {
            Storage::disk('local')->makeDirectory($this->directory);
        }
    }

    /**
     * Путь к шаблону
     *
     * @return string
     */
    public function getTemplate(): string
    {
        return Storage::disk('templates')->path("agent_templates/{$this->templateDoc}");
    }

    /**
     * Имя файла
     *
     * @return string
     */
    public function getFileName(): string
    {
        return $this->fileName ?? $this->generateFileName();
    }

    /**
     * @param string $fileName
     *
     * @return $this
     */
    public function setFileName(string $fileName): AgentScoreDocument
    {
        $this->fileName = $fileName;
        return $this;
    }

    /**
     * Путь к файлу
     *
     * @return string
     */
    public function getFullPath(): string
    {
        return Storage::disk('local')->path($this->getPath());
    }

    /**
     * @return string
     */
    public function getPath(): string
    {
        $fileName = $this->getFileName();
        return "{$this->directory}{$fileName}.docx";
    }

    /**
     * @return bool
     */
    public function exists(): bool
    {
        return Storage::disk('local')->exists($this->getPath());
    }

    /**
     * @return $this
     */
    public function save(): AgentScoreDocument
    {
        $this->templateProcessor->saveAs($this->getFullPath());

        $this->agentAct->score_path = $this->getFullPath();
        $this->agentAct->save();

        return $this;
    }

    /**
     * Генерация
     *
     * @return \App\Service\Agent\PackageOfDocuments\Documents\Catalog\AgentScoreDocument
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     */
    public function generate(array $data): AgentScoreDocument
    {
        $this->templateProcessor = new TemplateProcessor($this->getTemplate());
        return $this->makeReport($data)->save();
    }

    /**
     * @param array $data
     *
     * @return \App\Service\Agent\PackageOfDocuments\Documents\Catalog\AgentScoreDocument
     */
    public function makeReport(array $data): AgentScoreDocument
    {
        // Установить дату регистрации агента
        $this->setAgentRegistrationDate();
        // Установить диапазон дат
        $this->setAgentActStartFinishDate($data);
        // Первый день следующего месяца, за который генерируются акты
        $this->setAgentActLastMonthFirstDayDate();

        $lastDayOfDate = Carbon::parse($this->agentAct->date)->endOfMonth()->addDay();
        $fullTextDate = preg_replace('/«\d+»/', '«___»', $this->generateSimpleTextDate($lastDayOfDate));
        $this->templateProcessor->setValue('full_text_date', $fullTextDate);

        $textDate = mb_strtolower($this->generateMonthYearTextDate($this->agentAct->date));
        $this->templateProcessor->setValue('text_date', $textDate);

        $this->templateProcessor->setValue('fio', $this->agent->user->fio);

        $representativeFio = $this->agent->representative_fio ?? $this->agent->user->fio;
        $this->templateProcessor->setValue('individual_fio', $this->shortenFullName($representativeFio));

        $tax = $this->hasNDS() ? Helper::getNDS($this->agentAct->commission) : 0;
        $sum = $this->agentAct->commission - $tax;
        $this->templateProcessor->setValue('number', $this->agentAct->id . '-' . $lastDayOfDate->format('dmy'));
        $this->templateProcessor->setValue('sum', $this->formatSum($sum));
        $this->templateProcessor->setValue('sum_vat', $this->hasNDS() ? $this->formatSum($tax) : '-');
        $this->templateProcessor->setValue('final_sum', $this->formatSum($this->agentAct->commission));

        $commissionText = number_format((float)$this->agentAct->commission, 2, '.', '');
        $this->templateProcessor->setValue('text_sum', $this->convertFloatSumToText($commissionText));
        $this->templateProcessor->setValue('bank_name', $this->agent->bank_name);
        $this->templateProcessor->setValue('bank_bik', $this->agent->bank_bik);
        $this->templateProcessor->setValue('bank_account_number', $this->agent->bank_account_number);
        $this->templateProcessor->setValue('entity_inn', $this->agent->entity_inn);
        $this->templateProcessor->setValue('account_number', $this->agent->account_number);

        // Наименование поставщика (исполнителя)
        $entityFullName = strlen($this->agent->entity_inn) === 12 ? "Индивидуальный предприниматель {$this->agent->entity_full_name}"
            : $this->agent->entity_full_name;
        $this->templateProcessor->setValue('entity_full_name', $entityFullName);

        // КПП
        $kpp = strlen($this->agent->entity_inn) !== 10 ? '' : "КПП {$this->agent->entity_kpp}";
        $this->templateProcessor->setValue('entity_kpp_with_text', $kpp);

        return $this;
    }

    /**
     * @return string
     */
    protected function generateFileName(): string
    {
        return 'Счёт_' . Carbon::parse($this->agentAct->date)->format('Y-m-d');
    }

    /**
     * Есть ли НДС
     *
     * @return bool
     */
    private function hasNDS(): bool
    {
        return $this->agent->taxation_system === 'ОСН';
    }

}
