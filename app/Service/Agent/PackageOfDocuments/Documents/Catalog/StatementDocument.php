<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;

use App\Models\AgentUser;
use Exception;

use Carbon\Carbon;
use App\Formatters;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Storage;
use App\Service\Documents\DocumentAbstract;
use App\Service\Agent\PackageOfDocuments\Documents\AbstractAgentDocument;
use PhpOffice\PhpWord\TemplateProcessor;

class StatementDocument extends AbstractAgentDocument
{
    use Formatters;

    /** @var string Наименование шаблона */
    protected string $name = 'statement_file';

    /** @var string Наименование документа */
    protected string $title = 'Заявление';

    /** @var string Расширение */
    protected string $format = 'docx';

    /**
     * @var TemplateProcessor
     */
    protected TemplateProcessor $templateProcessor;

    /**
     * StatementDocument constructor.
     *
     * @param \App\Models\AgentUser $agent
     */
    public function __construct(AgentUser $agent)
    {
        parent::__construct($agent);
        $filename =  "{$this->name}.{$this->format}";
        $this->path = "agents/{$this->agent->id}/{$filename}";
    }

    /**
     * Генерация документа.
     *
     * @return DocumentAbstract
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     */
    public function generate(): DocumentAbstract
    {
        $this->makeDocument();
        return $this;
    }

    /**
     * Получить документ.
     *
     * @param null $attr
     *
     * @return string
     */
    public function get($attr = null)
    {
        // Если требуется подписанный документ
        if ($attr['signed'] === true) {
            $this->path = "agents/{$this->agent->id}/agent_{$this->agent->{$this->name}}.sig";
        }
        if ($this->disk->exists($this->path)) {
            return $this->disk->path($this->path);
        }
        return false;
    }

    /**
     * Сохранить документ.
     *
     * @param bool $temp Сохранение документа во временную директорию
     *
     * @return \App\Service\Documents\DocumentAbstract
     * @throws \Exception
     */
    public function save($temp = false): DocumentAbstract
    {
        if (empty($this->templateProcessor)) {
            throw new Exception('Документ не был сформирован');
        }

        $path = $this->path;
        if ($temp) {
            $path = '/temp_files/' . $this->getOriginalName();
        } else {
            $this->agent->update(['statement_file' => $this->getOriginalName()]);
            if (!$this->disk->exists("agents/{$this->agent->id}")) {
                $this->disk->makeDirectory('agents/' . $this->agent->id);
            }
        }
        $this->templateProcessor->saveAs($this->disk->path($path));

        return $this;
    }

    /**
     * Создание документа.
     *
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     */
    private function makeDocument()
    {
        $path = Helper::innType($this->agent->entity_inn) === Helper::TYPE_INN_IP
            ? "agent_templates/agent_statement_ip.docx"
            : "agent_templates/agent_statement_ul.docx";

        $this->templateProcessor = new TemplateProcessor(Storage::disk('templates')->path($path));
        $this->templateProcessor->setValue('entity_full_name', $this->agent->entity_full_name);
        $this->templateProcessor->setValue('entity_inn', $this->agent->entity_inn);
        $this->templateProcessor->setValue('entity_kpp', $this->agent->entity_kpp);
        $this->templateProcessor->setValue('entity_ogrnip', $this->agent->entity_ogrnip);
        $this->templateProcessor->setValue('entity_ogrn', $this->agent->entity_ogrn);
        $this->templateProcessor->setValue('entity_post_address', $this->agent->entity_post_address);
        $this->templateProcessor->setValue('entity_address', $this->agent->entity_address);
        $this->templateProcessor->setValue('entity_real_address', $this->agent->entity_real_address ?? $this->agent->entity_address);
        $this->templateProcessor->setValue('phone', $this->agent->user->phone);
        $this->templateProcessor->setValue('email', $this->agent->user->email);
        $this->templateProcessor->setValue('account_number', $this->agent->account_number);
        $this->templateProcessor->setValue('bank_name', $this->agent->bank_name);
        $this->templateProcessor->setValue('bank_bik', $this->agent->bank_bik);
        $this->templateProcessor->setValue('bank_account_number', $this->agent->bank_account_number);

        // ФИО и должность руководителя
        $this->templateProcessor->setValue('individual_position', $this->agent->individual_position);
        $this->templateProcessor->setValue('representative_fio', $this->agent->individual_fio);

        $this->templateProcessor->setValue('taxation_system', $this->agent->taxation_system);
        $this->templateProcessor->setValue('host', request()->getHost());

        if ($this->agent->taxation_system === 'ОСН') {
            $this->templateProcessor->setValue('taxation_system_osn', '⊠');
            $this->templateProcessor->setValue('taxation_system_usn', '□');
        } elseif ($this->agent->taxation_system === 'УСН') {
            $this->templateProcessor->setValue('taxation_system_osn', '□');
            $this->templateProcessor->setValue('taxation_system_usn', '⊠');
        } else {
            $this->templateProcessor->setValue('taxation_system_osn', '□');
            $this->templateProcessor->setValue('taxation_system_usn', '□');
        }

        // Дата заявления
        $statementDate = now();
        $this->templateProcessor->setValue('string_date', $this->generateFullTextDate($statementDate));
        $this->agent->update(['statement_date' => $statementDate]);

        // Доверенное лицо
        $agentAuthorized = '';
        if (!empty($this->agent->agent_authorized_person)) {
            $agentAuthorized = $this->agent->agent_authorized_person;
            if (!empty($this->agent->agent_authorized_position)) {
                $agentAuthorized .= ", {$this->agent->agent_authorized_position}";
            }
            if (!empty($this->agent->agent_authorized_based_on)) {
                $agentAuthorized .= ", действует на основании {$this->formatWords($this->agent->agent_authorized_based_on)}";
            }
        }
        $this->templateProcessor->setValue('agent_authorized', $agentAuthorized);

        // Подписант
        $signerPosition = Helper::innType($this->agent->entity_inn) === Helper::TYPE_INN_IP ? "ИП {$this->agent->user->fio}"
            : $this->agent->individual_position;
        $signerPerson = Helper::innType($this->agent->entity_inn) === Helper::TYPE_INN_IP ? $this->agent->user->fio
            : $this->agent->individual_fio;
        // Если есть доверенное лицо, оно выступает в качестве подписанта
        if (!empty($this->agent->agent_authorized_person)) {
            $signerPosition = $this->agent->agent_authorized_position;
            $signerPerson = $this->agent->agent_authorized_person;
        }
        $this->templateProcessor->setValue('signer_position', $signerPosition);
        $this->templateProcessor->setValue('signer_person', $signerPerson);
    }
}
