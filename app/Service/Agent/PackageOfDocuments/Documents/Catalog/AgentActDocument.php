<?php

namespace App\Service\Agent\PackageOfDocuments\Documents\Catalog;

use App\Formatters;
use App\Helpers\Helper;
use App\Models\AgentAct;
use App\Models\BankSigner;
use App\Enums\ProductTypeEnum;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;
use App\Service\Documents\Fields\AgentFields;
use App\Service\Documents\Fields\AgentActFields;

/**
 * Class AgentActDocument
 *
 * @package App\Service\Agent\PackageOfDocuments\Documents\Catalog\AgentScore
 */
class AgentActDocument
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
    protected $templateDoc = 'act.docx';

    /**
     * @var TemplateProcessor
     */
    protected TemplateProcessor $templateProcessor;

    /**
     * @var string
     */
    protected $fileName = 'Акт-отчёт об оказании услуг';

    /**
     * @var string
     */
    protected string $directory;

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
        if ($this->hasNDS() && Storage::disk('templates')->exists("agent_templates/nds_{$this->templateDoc}")) {
            return Storage::disk('templates')->path("agent_templates/nds_{$this->templateDoc}");
        }
        return Storage::disk('templates')->path("agent_templates/{$this->templateDoc}");
    }

    /**
     * Имя файла
     *
     * @return string
     */
    public function getFileName(): string
    {
        return "{$this->fileName}.docx";
    }

    /**
     * Путь к файлу
     *
     * @return string
     */
    public function getFullPath(): string
    {
        return Storage::disk('local')->path("{$this->directory}{$this->fileName}.docx");
    }

    /**
     * @return $this
     */
    public function save(): AgentActDocument
    {
        $this->templateProcessor->saveAs($this->getFullPath());
        return $this;
    }

    /**
     * Генерация
     *
     * @param array       $data
     * @param null|string $fileName
     *
     * @return string
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException|\PhpOffice\PhpWord\Exception\Exception
     */
    public function generate(array $data, string $fileName = null): string
    {
        $this->templateProcessor = new TemplateProcessor($this->getTemplate());
        $this->fileName = $fileName ?? $this->fileName;
        return $this->makeReport($data)->save()->getFullPath();
    }

    /**
     * Получить документ или сгенерировать новый
     *
     * @param array       $data
     * @param null|string $fileName
     *
     * @return string
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException|\PhpOffice\PhpWord\Exception\Exception
     */
    public function getOrGenerate(array $data, string $fileName = null): string
    {
        $this->fileName = $fileName ?? $this->fileName;
        if (!file_exists($this->getFullPath())) {
            return $this->generate($data, $fileName);
        }
        return $this->getFullPath();
    }

    /**
     * Создание акта
     *
     * @param $data
     *
     * @return $this
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function makeReport($data): AgentActDocument
    {
        // Первый день следующего месяца, за который генерируются акты
        $this->setAgentActLastMonthFirstDayDate();
        // Установить дату регистрации агента
        $this->setAgentRegistrationDate();
        // Установить диапазон дат
        $this->setAgentActStartFinishDate($data);

        $this->setAgentINN();
        $this->setAgentKPP();
        $this->setAgentAccount();
        $this->setAgentSigDate();

        // Номер
        $this->templateProcessor->setValue('number', $data['number']);

        // Период
        $this->templateProcessor->setValue('date', date('d.m.Y'));

        // Данные агента
        $this->templateProcessor->setValue('agent', $this->agent->entity_full_name);
        $this->templateProcessor->setValue('agent_rod', $this->formatWords($this->agent->entity_full_name));
        if (strlen($this->agent->entity_inn) === 12) {
            $this->templateProcessor->setValue('agent_data', "ОГРНИП: {$this->agent->entity_ogrnip}, ИНН: {$this->agent->entity_inn}");
        } else {
            $this->templateProcessor->setValue('agent_data', "ОГРН: {$this->agent->entity_ogrn}, ИНН: {$this->agent->entity_inn}");
        }

        // В лице ...
        $individual = '';
        $agentSigner = $this->shortenFullName($this->agent->individual_fio);
        $agentSignerPosition = $this->shortenFullName($this->agent->individual_position);
        $agentSignerBaseOn = '';
        if (!empty($this->agent->agent_authorized_person)) {
            $individual = $this->formatWords($this->agent->agent_authorized_position) . ' ' .
                $this->formatWords($this->agent->agent_authorized_person) . ', действующего на основании ' .
                $this->formatWords($this->agent->agent_authorized_based_on);
            $agentSigner = $this->shortenFullName($this->agent->agent_authorized_person);
            $agentSignerPosition = $this->agent->agent_authorized_position;
            $agentSignerBaseOn = $this->agent->agent_authorized_based_on;
        } elseif (strlen($this->agent->entity_inn) !== 12) {
            $individual = $this->formatWords($this->agent->individual_position) . ' ' .
                $this->formatWords($this->agent->individual_fio) . ', действующего на основании ' .
                $this->formatWords($this->agent->based_on);
        }
        $this->templateProcessor->setValue('individual', $individual);
        $this->templateProcessor->setValue('agent_signer', $agentSigner);
        $this->templateProcessor->setValue('agent_signer_position', $agentSignerPosition);
        $this->templateProcessor->setValue('agent_signer_base_on', $agentSignerBaseOn);

        // Подписант со стороны банка
        $bankSigner = BankSigner::first();
        $this->templateProcessor->setValue('bank_signer', $bankSigner->fio);
        $this->templateProcessor->setValue('bank_signer_rod', $this->formatWords($bankSigner->fio));
        $this->templateProcessor->setValue('bank_signer_position', $bankSigner->position);
        $this->templateProcessor->setValue('bank_signer_position_rod', $this->formatWords($bankSigner->position));
        $this->templateProcessor->setValue('bank_signer_based_on', $bankSigner->based_on);
        $this->templateProcessor->setValue('bank_signer_based_on_rod', $this->formatWords($bankSigner->based_on));

        // Таблица
        $this->templateProcessor->cloneRow('entity', count($data['bids']));

        foreach ($data['bids'] as $i => $bid) {
            $index = $i + 1;
            $this->templateProcessor->setValue("i#{$index}", "$index.");
            // Установить номер заявки
            $this->setAgentActEntityBidNumber($index, $bid);
            $this->templateProcessor->setValue("entity#{$index}", str_replace('&', '-', $bid['entity_full_name']));
            $this->templateProcessor->setValue("entity_inn#{$index}", $bid['entity_inn']);
            $this->templateProcessor->setValue("entity_contract#{$index}", 'Исполнение обязательств по контракту №' . $bid['number_request']);
            $this->templateProcessor->setValue("entity_bg_type#{$index}", ProductTypeEnum::from($bid['bg_types'])->getTitle());
            $this->templateProcessor->setValue("entity_exec_sum#{$index}", $this->formatSum($bid['exec_sum']));
            $this->templateProcessor->setValue("entity_desired_commission#{$index}", $this->formatSum($bid['desired_commission']));
            $this->templateProcessor->setValue("entity_released_date#{$index}", $bid['released_date']);
            $this->templateProcessor->setValue("entity_reward_percent#{$index}", (string)round(($bid['final_reward_percent'] ?? 0.00), 2));
            $this->templateProcessor->setValue("entity_final_reward_percent#{$index}", (string)round(($bid['final_reward_percent'] ?? 0.00), 2));
            $this->templateProcessor->setValue("entity_final_reward#{$index}", $this->formatSum($bid['final_reward']));
            $this->templateProcessor->setValue("entity_reward_excess#{$index}", $this->formatSum($bid['reward_excess']));
            $this->templateProcessor->setValue("amount#{$index}", $this->formatSum($bid['amount']));
            $tax = Helper::getNDS((float)$bid['final_reward']);
            $this->templateProcessor->setValue("amount_tax#{$index}", $tax);
        }

        $this->templateProcessor->setValue('exec_sum', $this->formatSum($data['exec_sum']));
        $this->templateProcessor->setValue('desired_commission', $this->formatSum($data['desired_commission']));
        $this->templateProcessor->setValue('final_reward', $this->formatSum($data['final_reward']));
        $this->templateProcessor->setValue('final_reward_text', $this->convertFloatSumToText($data['final_reward']));
        $this->templateProcessor->setValue('amount_sum', $this->formatSum($data['amount']));

        // НДС
        if ($this->hasNDS()) {
            $tax = Helper::getNDS((float)$data['final_reward']);
            $taxText = $this->convertFloatSumToText($tax);
            $this->templateProcessor->setValue('taxation_system', "в т.ч. НДС 20% в размере $tax $taxText");
            $this->templateProcessor->setValue('tax', $tax);
            $this->templateProcessor->setValue('tax_text', $taxText);
        } else {
            $this->templateProcessor->setValue('taxation_system', 'НДС не облагается в связи с применением упрощенной системы налогообложения');
        }

        return $this;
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
