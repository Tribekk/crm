<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;

use App\Models\Acts\Act;
use Carbon\Carbon;
use App\Formatters;
use App\Models\AgentAct;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use App\Service\Documents\DocumentAbstract;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpWord\Exception\CopyFileException;
use App\Service\Agent\PackageOfDocuments\Documents\AbstractAgentDocument;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;

/**
 * Счёт-фактра агента, привязана к Акту
 * Class AgentInvoiceDocument
 *
 * @package App\Service\Agent\PackageOfDocuments\Documents\Catalog
 */
class AgentInvoiceDocument extends AbstractAgentDocument
{
    use Formatters;

    /**
     * @var string
     */
    protected string $title = 'Счет-фактура';

    /**
     * @var string
     */
    protected string $name;

    /**
     * @var object
     */
    protected $documentDate;

    /**
     * @var string
     */
    protected string $format = 'xlsx';

    /**
     * Акт по которому генерируется счёт-фактура
     *
     * @var \App\Models\AgentAct
     */
    protected $agentAct;

    /**
     * @var Spreadsheet
     */
    private $spreadsheet;

    /**
     * @var Worksheet
     */
    private $worksheet;

    /**
     * InkasoDocument constructor.
     *
     * @param Act $agentAct
     */
    public function __construct(Act $agentAct)
    {
        parent::__construct($agentAct->agent);
        $this->agentAct = $agentAct;
        $this->documentDate = Carbon::parse($agentAct->date)->endOfMonth();
        $this->name = 'Счёт-фактура_' . $this->formatDate($this->documentDate, 'Y-m-d');
        $this->path = 'agents/' . $this->agent->id . '/' . $this->getOriginalName();
    }

    /**
     * Генерация документа
     *
     * @return \App\Service\Documents\DocumentAbstract
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     */
    public function generate(): DocumentAbstract
    {
        $this->makeDocument();
        return $this;
    }

    /**
     * Получить документ
     *
     * @param null $attr
     *
     * @return string
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function get($attr = null)
    {
        if ($this->disk->exists($this->path)) {
            return $this->disk->path($this->path);
        }

        throw new FileNotFoundException('По данному агенту не найден документ ' . $this->name . '!');
    }

    /**
     * Получить документ или сгенерировать новый
     *
     * @param null $attr
     *
     * @return string
     */
    public function getOrGenerate($attr = null)
    {
        if (!$this->disk->exists($this->path)) {
            $this->generate()->save();
        }

        return $this->disk->path($this->path);
    }

    /**
     * Получить подписанный документ
     *
     * @return string
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function getSigned()
    {
        $path_to_sig = $this->path . '.sig';
        if ($this->disk->exists($path_to_sig)) {
            return $this->disk->path($path_to_sig);
        }

        throw new FileNotFoundException('По данному агенту не найдена счёт-фактура: ' . $this->name . '.sig');
    }

    /**
     * Сохранить документ
     *
     * @param bool $temp Сохранение документа во временную директорию
     *
     * @return \App\Service\Documents\DocumentAbstract
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    public function save($temp = false): DocumentAbstract
    {
        if (empty($this->spreadsheet)) {
            throw new \Exception('Документ не был сформирован');
        }
        $writer = IOFactory::createWriter($this->spreadsheet, 'Xlsx');
        $path = $this->path;
        if ($temp) {
            $path = '/temp_files/' . $this->getOriginalName();
        }

        $pathDir = "agents/{$this->agent->id}";
        if (! $this->disk->exists($pathDir)) {
            $this->disk->makeDirectory($pathDir);
        }

        $writer->save($this->disk->path($path));
        if (!$temp) {
            $this->agentAct->invoice_path = $path;
        }

        AgentAct::where('id', $this->agentAct->id)->update(['invoice_path' => $this->disk->path($path)]);

        return $this;
    }

    /**
     * Путь для счет-фактуры
     *
     * @return string
     */
    public function getFullPath(): string
    {
        return $this->disk->path($this->path);
    }

    /**
     * Создание документа
     *
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     */
    private function makeDocument()
    {
        $number = $this->agentAct->id . '-' . $this->documentDate->format('dmy');
        $full_text_date = $this->generateSimpleTextDate($this->documentDate);

        if (strlen($this->agent->entity_inn) == 12) {
            $entity_full_name = 'Индивидуальный предприниматель ' . $this->agent->user->fio;
        } else {
            $entity_full_name = $this->agent->entity_full_name;
        }

        $template_file = config('_project.name') . '/doc_templates/agent_templates/invoice.xlsx';
        $this->spreadsheet = IOFactory::load(Storage::disk('storage_docs')->path($template_file));

        $worksheet = $this->spreadsheet->setActiveSheetIndex('0');

        $worksheet->getCell('B5')->setValue($number);
        $worksheet->getCell('G5')->setValue($full_text_date);
        $worksheet->getCell('B7')->setValue($entity_full_name);
        $worksheet->getCell('B8')->setValue($this->agent->entity_address);
        $worksheet->getCell('B9')->setValue($this->agent->entity_inn . '/' . $this->agent->entity_kpp);

        $worksheet->getCell('B11')->setValue($this->agent->bank_name . ', ' . $this->agent->entity_address);
        $worksheet->getCell('B13')->setValue($this->agent->bank_name);
        $worksheet->getCell('B14')->setValue($this->agent->entity_address);
        $worksheet->getCell('B15')->setValue($this->agent->entity_inn . '/' . $this->agent->entity_kpp);

        // $tax = Helper::getNDS((float)$this->agentAct->commission);

        $dateFrom = Carbon::parse($this->agentAct->date)->format('d.m.Y');
        $dateTo = Carbon::parse($this->agentAct->date)->endOfMonth()->format('d.m.Y');

        $worksheet->getCell('A23')->setValue("Агентское вознаграждение за Услуги по привлечению Клиентов в целях выдачи Банковских продуктов с $dateFrom г. по $dateTo г.");

        $worksheet->getCell('G23')->setValue('=K23/1.2');
        $worksheet->getCell('G24')->setValue('=SUM(G23)');

        $worksheet->getCell('J23')->setValue('=K23-G23');
        $worksheet->getCell('J24')->setValue('=SUM(J23)');

        $worksheet->getCell('K23')->setValue($this->agentAct->commission);
        $worksheet->getCell('K24')->setValue('=SUM(K23)');
    }
}
