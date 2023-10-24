<?php

namespace App\Service\Act\Documents;

use App\Enums\BidTypeEnum;
use App\Enums\TaxSystemEnum;
use App\Models\Entity;
use App\Helpers\Helper;
use App\Models\AgentUser;
use App\Helpers\WordFormatters;
use Illuminate\Support\Facades\Log;
use App\Service\Agent\Acts\DTO\ActDTO;
use App\Service\Agent\Acts\DTO\BidDTO;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;
use App\Service\Documents\DocumentAbstract;
use App\Service\Documents\Agents\AbstractAgentDocument;
use Carbon\Carbon;

/**
 * Class AgentActDocument
 *
 * @package App\Service\Documents\Agents\Catalog\AgentScore
 */
class AgentActDocument extends AbstractAgentDocument
{

    /**
     * @var string
     *      e.g. Акт_2022-01-01(integrator)
     *           Акт_2022-01-01(integrator_m)
     */
    public static string $fileNameMask = 'Акт_%date(%agreement_target)';

    /**
     * @var TemplateProcessor
     */
    protected TemplateProcessor $templateProcessor;

    /**
     * @var null|string
     */
    protected ?string $fileName = null;

    /**
     * @var \App\Service\Agent\Acts\DTO\ActDTO
     */
    protected ActDTO $dto;

    /**
     * @var \App\Models\Entity
     */
    protected Entity $agentEntity;

    /**
     * @var float
     */
    protected float $totalPrice = 0.0;

    /**
     * @var string
     */
    protected string $format = 'docx';

    /**
     * AgentActDocument constructor.
     *
     * @param \App\Models\AgentUser              $agent
     * @param \App\Service\Agent\Acts\DTO\ActDTO $dto
     */
    public function __construct(AgentUser $agent, ActDTO $dto)
    {
        $this->dto = $dto;
        $this->agentEntity = $agent->entity;

        parent::__construct($agent);
    }

    /**
     * Путь к шаблону
     *
     * @return string
     */
    public function getTemplate(): string
    {
        return Storage::disk('templates')
            ->path("agent_templates/act-{$this->dto->agreementTarget->getLowerCaseValue()}.docx");
    }

    /**
     * Имя файла
     *
     * @return string
     */
    public function getFileName(): string
    {
        if ($this->fileName === null) {
            return $this->generateFileName() . '.' . $this->getFormat();
        }
        return "{$this->fileName}." . $this->getFormat();
    }

    /**
     * Путь к файлу
     *
     * @return string
     */
    public function getFullPath(): string
    {
        return $this->disk->path("agents/{$this->agent->id}/{$this->getFileName()}");
    }

    /**
     * @param string $fileName
     *
     * @return \App\Service\Documents\Agents\Catalog\AgentActDocument
     */
    public function setFileName(string $fileName): AgentActDocument
    {
        $this->fileName = $fileName;
        return $this;
    }

    /**
     * Сохранить акт
     *
     * @param boolean $temp
     *
     * @return \App\Service\Documents\DocumentAbstract
     */
    public function save(bool $temp = false): DocumentAbstract
    {
        $this->templateProcessor->saveAs($this->getFullPath());
        return $this;
    }

    /**
     * Сгенерировать акт
     *
     * @return \App\Service\Documents\DocumentAbstract
     *
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException|\PhpOffice\PhpWord\Exception\CreateTemporaryFileException|\PhpOffice\PhpWord\Exception\Exception
     */
    public function generate(): DocumentAbstract
    {
        $this->templateProcessor = new TemplateProcessor($this->getTemplate());
        return $this->makeReport();
    }

    /**
     * Получить путь к акту
     *
     * @return string
     */
    public function getPath(): string
    {
        return "agents/{$this->agent->id}/{$this->getFileName()}";
    }

    /**
     * Создание акта
     *
     * @return $this
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function makeReport(): AgentActDocument
    {
        // Период
        $this->templateProcessor->setValue('date_start', $this->dto->from->format('d.m.Y'));
        $this->templateProcessor->setValue('date_finish', $this->dto->to->format('d.m.Y'));
        $this->templateProcessor->setValue('date', $this->dto->to->format('d.m.Y'));

        // Данные агента
        $this->templateProcessor->setValue('agent', $this->agentEntity->short_name ? : $this->agentEntity->full_name);
        $this->templateProcessor->setValue('agent_rod', WordFormatters::formatWords($this->agentEntity->full_name));
        $ogrnTitle = $this->agent->isIP() ? 'ОГРНИП' : 'ОГРН';
        $this->templateProcessor->setValue('agent_data', "{$ogrnTitle}: {$this->agentEntity->ogrn}, ИНН: {$this->agentEntity->inn}");

        // В лице ...
        $individual = '';
        $agentSigner = $this->agent->fio ? Helper::shortenFullName($this->agent->fio) : '';
        if (!empty($this->agent->agent_authorized_person)) {
            $individual = WordFormatters::formatWords($this->agent->agent_authorized_position) . ' ' .
                WordFormatters::formatWords($this->agent->agent_authorized_person) . ', действующего на основании ' .
                WordFormatters::formatWords($this->agent->agent_authorized_based_on);
            $agentSigner = Helper::shortenFullName($this->agent->agent_authorized_person);
        } elseif ($this->agent->isUL()) {
            $individual = WordFormatters::formatWords($this->agent->position) . ' ' .
                WordFormatters::formatWords($this->agent->fio) . ', действующего на основании ' .
                WordFormatters::formatWords($this->agent->based_on);
        }
        $this->templateProcessor->setValue('individual', $individual);
        $this->templateProcessor->setValue('agent_signer', $agentSigner);

        // Таблица
        $this->templateProcessor->cloneRow('entity', $this->dto->bids->count());
        $this->totalPrice = 0;

        /** @var \App\Service\Agent\Acts\DTO\BidDTO $bid */
        foreach ($this->dto->bids as $i => $bid) {
            $index = $i + 1;
            $this->templateProcessor->setValue("i#{$index}", "$index.");
            $this->templateProcessor->setValue("entity#{$index}", Helper::sanitizeTextForDocument($bid->principal_full_name));
            $this->templateProcessor->setValue("entity_inn#{$index}", $bid->principal_inn);
            # Наименование услуги
            $this->templateProcessor->setValue("entity_contract#{$index}", $this->generateBidTypeTitle($bid));
            # Сумма услуги (гарантии)
            $this->templateProcessor->setValue("entity_exec_sum#{$index}", WordFormatters::formatSum($bid->exec_sum));
            # Размер дохода, полученного Банком
            $this->templateProcessor->setValue("entity_desired_commission#{$index}", WordFormatters::formatSum($bid->final_commission));
            # Дата оказания услуги (дата выдачи банковской гарантии)
            $this->templateProcessor->setValue("entity_released_date#{$index}", Carbon::parse($bid->release_date)->format('d.m.Y'));
            # Размер вознаграждения Агента, %
            if (empty($bid->sub_rewards)) {
                Log::warning('Генерация акта: ' . $bid->number_request . '- отсутствует расчет для агента');
            }
            $rewardPercent = $bid->sub_rewards['agent']['final_reward_percent'] ?? 0;
            $this->templateProcessor->setValue("entity_reward_percent#{$index}", (string)round(($rewardPercent ?? 0.00), 2));
            # Сумма вознаграждения Агента, руб.
            $rewardValue = $bid->sub_rewards['agent']['final_reward'] ?? 0;
            $this->templateProcessor->setValue("entity_final_reward#{$index}", WordFormatters::formatSum($rewardValue));
            $this->totalPrice += $rewardValue;
        }

        $this->templateProcessor->setValue('exec_sum', WordFormatters::formatSum($this->dto->statistics->exec_sum));
        $this->templateProcessor->setValue('desired_commission', WordFormatters::formatSum($this->dto->statistics->final_commission));
        $this->templateProcessor->setValue('final_reward', WordFormatters::formatSum($this->totalPrice));
        $this->templateProcessor->setValue('final_reward_text', WordFormatters::convertFloatSumToText($this->totalPrice));

        // НДС
        $taxSystem = TaxSystemEnum::from($this->agent->taxation_system);
        if ($taxSystem->equals(TaxSystemEnum::OSN())) {
            $tax = $this->totalPrice / 120 * 20;
            $taxText = WordFormatters::convertFloatSumToText($tax, 'рубль РФ');
            $this->templateProcessor->setValue('taxation_system', "в т.ч. НДС 20% в размере $tax $taxText");
        } else {
            $this->templateProcessor->setValue('taxation_system', 'НДС не облагается в связи с применением упрощенной системы налогообложения');
        }

        return $this;
    }

    /**
     * @param \App\Service\Agent\Acts\DTO\BidDTO $bid
     *
     * @return string
     */
    private function generateBidTypeTitle(BidDTO $bid): string
    {
        $bidTypeText = BidTypeEnum::from($bid->bg_type)->getTitle();
        return $bidTypeText . ', ' . $bid->number_request;
    }

    /**
     * Получить путь к акту
     *
     * @param null|array $attr
     *
     * @return null|string
     */
    public function get(?array $attr): ?string
    {
        return $this->getPath();
    }

    /**
     * @return float
     */
    public function getTotalPrice(): float
    {
        return $this->totalPrice;
    }

    /**
     * @return string
     */
    protected function generateFileName(): string
    {
        return strtr(
            self::$fileNameMask,
            [
                '%date' => $this->dto->from->format('Y-m-d'),
                '%agreement_target' => $this->dto->agreementTarget->getLowerCaseValue(),
            ]
        );
    }
}
