<?php

namespace App\Service\Act\Documents;

use App\Enums\TaxSystemEnum;
use Carbon\Carbon;
use App\Helpers\Helper;
use App\Models\AgentAct;
use App\Helpers\WordFormatters;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;
use App\Service\Documents\Agents\AbstractAgentDocument;

/**
 * Class AgentScoreReport
 *
 * @package App\Service\Documents\Agents\Catalog\AgentScore
 */
class AgentPaymentInvoiceDocument extends AbstractAgentDocument
{

    /**
     * @var string
     *      e.g. Счет_2022-01-01(integrator)
     *           Счет_2022-01-01(integrator_m)
     */
    public static string $fileNameMask = 'Счет_%date(%agreement_target)';

    /**
     * @var \App\Models\AgentUser
     */
    protected $agent;

    /**
     * @var \App\Models\AgentAct
     */
    protected $agentAct;

    /**
     * @var TemplateProcessor
     */
    protected $templateProcessor;

    /**
     * @var null|Carbon
     */
    protected ?Carbon $documentDate;

    /**
     * @var \App\Models\Entity
     */
    protected $agentEntity;

    /**
     * @var string
     */
    public string $format = 'docx';

    /**
     * AgentPaymentInvoice constructor.
     *
     * @param \App\Models\AgentAct $agentAct
     */
    public function __construct(AgentAct $agentAct)
    {
        $this->agentAct = $agentAct;
        $this->agent = $agentAct->agent;
        $this->agentEntity = $this->agent->entity;

        parent::__construct($this->agent);
    }

    /**
     * Путь к шаблону
     *
     * @return string
     */
    public function getTemplate(): string
    {
        return Storage::disk('templates')
            ->path("agent_templates/payment-invoice-{$this->agentAct->agreement_target->getLowerCaseValue()}.docx");
    }

    /**
     * Имя файла
     *
     * @return string
     */
    public function getFileName(): string
    {
        return strtr(
            self::$fileNameMask,
            [
                '%date' => $this->agentAct->date->format('Y-m-d'),
                '%agreement_target' => $this->agentAct->agreement_target->getLowerCaseValue(),
            ]
        ) . '.' . $this->getFormat();
    }

    /**
     * Путь к файлу
     *
     * @return string
     */
    public function getFullPath(): string
    {
        return $this->disk->path($this->getPath());
    }

    /**
     * @return string
     */
    public function getPath(): string
    {
        return "agents/{$this->agent->id}/{$this->getFileName()}";
    }

    /**
     * @param boolean $temp
     *
     * @return $this
     */
    public function save(bool $temp = false): AgentPaymentInvoiceDocument
    {
        if ($this->exists()) {
            $this->disk->delete($this->getPath());
        }
        $this->templateProcessor->saveAs($this->getFullPath());
        return $this;
    }

    /**
     * @return \App\Service\Documents\Agents\Catalog\AgentPaymentInvoiceDocument
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     */
    public function generate(): AgentPaymentInvoiceDocument
    {
        $this->templateProcessor = new TemplateProcessor($this->getTemplate());
        $this->makeReport();
        return $this;
    }

    /**
    /**
     * @return $this
     */
    public function makeReport(): AgentPaymentInvoiceDocument
    {
        $endOfMonth = Carbon::parse($this->agentAct->date)->endOfMonth();
        $fullTextDate = preg_replace('/«\d+»/', '«___»', WordFormatters::generateSimpleTextDate($endOfMonth));
        $this->templateProcessor->setValue('full_text_date', $fullTextDate);

        $textDate = mb_strtolower(WordFormatters::generateMonthYearTextDate($this->agentAct->date));
        $this->templateProcessor->setValue('text_date', $textDate);

        $this->templateProcessor->setValue('fio', $this->agent->user->fio);

        $representativeFio = $this->agent->fio;
        $this->templateProcessor->setValue('individual_fio', Helper::shortenFullName($representativeFio));

        $taxSystem = TaxSystemEnum::from($this->agent->taxation_system);
        $tax = $taxSystem->equals(TaxSystemEnum::OSN()) ? $this->agentAct->commission / 120 * 20 : 0;
        $sum = $this->agentAct->commission - $tax;
        $this->templateProcessor->setValue('number', $this->agentAct->id . '-' . $endOfMonth->format('dmy'));
        $this->templateProcessor->setValue('sum', WordFormatters::formatSum($sum));
        $this->templateProcessor->setValue('sum_vat', WordFormatters::formatSum($tax));
        $this->templateProcessor->setValue('final_sum', WordFormatters::formatSum($this->agentAct->commission));

        $commissionText = number_format((float)$this->agentAct->commission, 2, '.', '');
        $this->templateProcessor->setValue('text_sum', WordFormatters::convertFloatSumToText($commissionText));
        $this->templateProcessor->setValue('bank_name', $this->agent->bank_name);
        $this->templateProcessor->setValue('bank_bik', $this->agent->bank_bik);
        $this->templateProcessor->setValue('bank_account_number', $this->agent->bank_account_number);
        $this->templateProcessor->setValue('entity_inn', $this->agentEntity->inn);
        $this->templateProcessor->setValue('account_number', $this->agent->account_number);

        // Наименование поставщика (исполнителя)
        $entityFullName = $this->agent->isIP() ?
            "Индивидуальный предприниматель {$this->agent->fio}" :
            $this->agentEntity->full_name;

        $this->templateProcessor->setValue('entity_full_name', $entityFullName);

        // КПП
        $kpp = $this->agent->isIP() ? '' : "КПП {$this->agentEntity->kpp}";
        $this->templateProcessor->setValue('entity_kpp_with_text', $kpp);

        return $this;
    }

    /**
     * @param null|array $attr
     *
     * @return null|string
     */
    public function get(?array $attr): ?string
    {
        return $this->getPath();
    }
}
