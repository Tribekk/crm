<?php

namespace App\Service\Act\Documents;

use App\Enums\TaxSystemEnum;
use App\Models\AgentAct;
use App\Helpers\WordFormatters;
use App\Service\Documents\Agents\AbstractAgentDocument;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

/**
 * Счёт-фактра агента, привязана к Акту
 * Class AgentInvoiceDocument
 *
 * @package App\Service\Documents\Agents\Catalog
 */
class AgentInvoiceDocument extends AbstractAgentDocument
{
    /**
     * @var string
     *      e.g. Счёт-фактура_2022-01-01(integrator)
     *           Счёт-фактура_2022-01-01(integrator_m)
     */
    public static string $fileNameMask = 'Счёт-фактура_%date(%agreement_target)';

    /**
     * @var \App\Models\AgentUser
     */
    protected $agent;

    /**
     * @var string
     */
    protected string $title = 'Счет-фактура';

    /**
     * @var string
     */
    protected string $name;

    /**
     * @var null|Carbon
     */
    protected ?Carbon $documentDate;

    /**
     * @var string
     */
    protected string $format = 'xlsx';

    /**
     * @var AgentAct
     */
    protected $agentAct;

    /**
     * @var null|Spreadsheet
     */
    private ?Spreadsheet $spreadsheet;

    /**
     * @var string
     */
    protected string $templateDoc = 'invoice.xlsx';

    /**
     * InkasoDocument constructor.
     *
     * @param \App\Models\AgentAct $agentAct
     */
    public function __construct(AgentAct $agentAct)
    {
        parent::__construct($agentAct->agent);
        $this->agentAct = $agentAct;
        $this->agent = $agentAct->agent;
        $this->documentDate = Carbon::parse($agentAct->date)->endOfMonth();

        parent::__construct($this->agent);
    }

    /**
     * @return AgentInvoiceDocument
     */
    public function generate(): AgentInvoiceDocument
    {
        $this->makeDocument();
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

    /**
     * Получить путь к файлу
     * @return string
     */
    public function getPath(): string
    {
        return "agents/{$this->agent->id}/{$this->getFileName()}";
    }

    /**
     * Получить полный путь к файлу
     *
     * @return string
     */
    public function getFullPath(): string
    {
        return $this->disk->path($this->getPath());
    }

    /**
     * Получить наименование файла
     *
     * @return string
     */
    public function getFileName(): string
    {
        $fileStamp = $this->documentDate->clone()->addDay();

        return strtr(
            self::$fileNameMask,
            [
                '%date' => $fileStamp->format('Y-m-d'),
                '%agreement_target' => $this->agentAct->agreement_target->getLowerCaseValue(),
            ]
        ) . '.' . $this->getFormat();
    }

    /**
     * @param bool $temp - сохранить во временную директорию
     *
     * @return AgentInvoiceDocument
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    public function save(bool $temp = false): AgentInvoiceDocument
    {
        if (empty($this->spreadsheet)) {
            throw new \Exception('Документ не был сформирован');
        }

        $writer = IOFactory::createWriter($this->spreadsheet, 'Xlsx');

        if ($this->exists()) {
            $this->disk->delete($this->getPath());
        }

        $writer->save($this->getFullPath());

        return $this;
    }

    /**
     * @return string
     */
    public function getTemplate(): string
    {
        return Storage::disk('templates')->path("agent_templates/{$this->templateDoc}");
    }

    /**
     * Создание документа
     *
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     */
    private function makeDocument(): void
    {
        $this->spreadsheet = IOFactory::load($this->getTemplate());

        $number = $this->agentAct->id . '-' . $this->documentDate->format('dmy');
        $full_text_date = WordFormatters::generateSimpleTextDate($this->documentDate);

        if ($this->agent->isIP()) {
            $entity_full_name = 'Индивидуальный предприниматель ' . $this->agent->fio;
        } else {
            $entity_full_name = $this->agent->entity->full_name;
        }

        $template_file = 'agent_templates/invoice.xlsx';
        $worksheet = $this->spreadsheet->setActiveSheetIndex(0);

        $worksheet->getCell('B5')->setValue($number);
        $worksheet->getCell('G5')->setValue($full_text_date);
        $worksheet->getCell('B7')->setValue($entity_full_name);
        $worksheet->getCell('B8')->setValue($this->agent->entity->address);
        $worksheet->getCell('B9')->setValue($this->agent->entity->inn . '/' . $this->agent->entity->kpp);

        $taxSystem = TaxSystemEnum::from($this->agent->taxation_system);
        if ($taxSystem->equals(TaxSystemEnum::OSN())) {
            $sum_vat = $this->agentAct->commission / 120 * 20;
        } else {
            $sum_vat = 0;
        }

        $dateFrom = Carbon::parse($this->agentAct->date)->format('d.m.Y');
        $dateTo = Carbon::parse($this->agentAct->date)->endOfMonth()->format('d.m.Y');

        $worksheet->getCell('A23')->setValue(
            "Агентское вознаграждение за Услуги по привлечению Клиентов в целях выдачи Банковских продуктов с $dateFrom г. по $dateTo г."
        );

        //$sum = $this->agentAct->commission - $sum_vat; // при переносе заметил, что не используется
        $worksheet->getCell('G23')->setValue('=K23/1.2');
        $worksheet->getCell('G24')->setValue('=SUM(G23)');

        $worksheet->getCell('J23')->setValue('=K23-G23');
        $worksheet->getCell('J24')->setValue('=SUM(J23)');

        $worksheet->getCell('K23')->setValue($this->agentAct->commission);
        $worksheet->getCell('K24')->setValue('=SUM(K23)');
    }
}
