<?php

namespace App\Service\Act\Documents\Generator;

use App\Enums\BidTypeEnum;
use App\Enums\Documents\DocumentFields\DocumentBlockFieldsEnum;
use App\Enums\Documents\DocumentFields\DocumentBlocksEnum;
use App\Enums\Documents\DocumentFields\DocumentFieldsEnum;
use App\Helpers\WordFormatters;
use App\Models\Acts\Act;
use App\Models\Entity\EntityLicense;
use App\Service\Act\AgentDataSource;
use App\Service\Act\DTO\StatisticsDTO;
use Carbon\Carbon;
use ClassTransformer\Exceptions\ClassNotFoundException;

class FieldsMapService
{
    /** @var Act Документ */
    protected Act $agentAct;

    /** @var AgentDataSource Данные */
    protected AgentDataSource $dataSource;

    /** @var StatisticsDTO Статистика */
    protected StatisticsDTO $statistics;

    /**
     * @param Act $agentAct
     */
    public function __construct(Act $agentAct, AgentDataSource $dataSource)
    {
        $this->agentAct = $agentAct;
        $this->dataSource = $dataSource;
    }

    /**
     * @return StatisticsDTO
     * @throws ClassNotFoundException
     */
    private function getStatistics(): StatisticsDTO
    {
        if (empty($this->statistics)) {
            $this->statistics = $this->dataSource->getStatistics();
        }
        return $this->statistics;
    }

    /**
     * @param string $field
     *
     * @return string
     * @throws ClassNotFoundException
     */
    public function getField(string $field): string
    {
        switch ($field) {
            case DocumentFieldsEnum::CURRENT_DATE:
                return Carbon::now()->format('d.m.Y');
            case DocumentFieldsEnum::CURRENT_DATE_FULL_TEXT:
                return WordFormatters::generateFullTextDate(Carbon::now());
            case DocumentFieldsEnum::CURRENT_MONTH_FULL_TEXT:
                return WordFormatters::generateFullTextMonth(Carbon::now());
            case DocumentFieldsEnum::DATE_FROM:
                return $this->agentAct->date->format('d.m.Y');
            case DocumentFieldsEnum::DATE_TO:
                $to = $this->agentAct->date->copy();
                return $to->endOfMonth()->format('d.m.Y');
            case DocumentFieldsEnum::AGENT_FIO:
                return $this->agentAct->agent->fio;
            case DocumentFieldsEnum::TOTAL_EXEC_SUM:
                return WordFormatters::formatSum($this->getStatistics()->exec_sum);
            case DocumentFieldsEnum::TOTAL_BANK_COMMISSION:
                return WordFormatters::formatSum($this->getStatistics()->bank_commission);
            case DocumentFieldsEnum::TOTAL_FINAL_REWARD:
                return WordFormatters::formatSum($this->getStatistics()->total_final_reward);
            case DocumentFieldsEnum::TOTAL_FINAL_REWARD_TEXT:
                return WordFormatters::convertFloatSumToText($this->getStatistics()->total_final_reward);
            case DocumentFieldsEnum::TOTAL_FINAL_COMMISSION:
                return WordFormatters::formatSum($this->getStatistics()->final_commission);
            case DocumentFieldsEnum::TOTAL_BID_COUNT:
                return WordFormatters::formatSum($this->getStatistics()->count, 0);
            case DocumentFieldsEnum::TAX_NDS_LABEL:
                return !$this->agentAct->agent->hasNDS() ? 'НДС не облагается в связи с применением упрощенной системы налогообложения'
                    : 'в т.ч. НДС 20% в размере ';
            case DocumentFieldsEnum::TAX_NDS:
                if (!$this->agentAct->agent->hasNDS()) {
                    return '';
                }
                return WordFormatters::formatSum($this->agentAct->commission_tax ?? 0);
            case DocumentFieldsEnum::TAX_NDS_TEXT:
                if (!$this->agentAct->agent->hasNDS()) {
                    return '';
                }
                return WordFormatters::convertFloatSumToText($this->agentAct->commission_tax ?? 0);
        }
        return '';
    }

    /**
     * @param string $block
     *
     * @return array[]|null
     */
    public function getBlock(string $block): ?array
    {
        switch ($block) {
            case DocumentBlocksEnum::AGENT_RELEASED_BIDS:
                return $this->getAgentReleasedBids();
        }
        return [[]];
    }

    /**
     * Данные агента по выданным заявкам
     *
     * @return array
     */
    private function getAgentReleasedBids(): array
    {
        $replacements = [];
        $bids = $this->dataSource->getBids();
        /** @var EntityLicense $license */
        foreach ($bids as $i => $bid) {
            $replacements[] = [
                DocumentBlockFieldsEnum::INDEX => ($i + 1),
                DocumentBlockFieldsEnum::PRINCIPAL_FULL_NAME => $bid->principal_full_name,
                DocumentBlockFieldsEnum::PRINCIPAL_INN => $bid->principal_inn,
                DocumentBlockFieldsEnum::NUMBER_REQUEST => $bid->number_request,
                DocumentBlockFieldsEnum::BG_TYPE_TITLE => BidTypeEnum::from($bid->bg_type)->getTitle(),
                DocumentBlockFieldsEnum::EXEC_SUM => WordFormatters::formatSum($bid->exec_sum),
                DocumentBlockFieldsEnum::BANK => $bid->bank,
                DocumentBlockFieldsEnum::BANK_COMMISSION => WordFormatters::formatSum($bid->bank_commission),
                DocumentBlockFieldsEnum::TARIFF_VALUE => WordFormatters::formatSum($bid->tariff_value),
                DocumentBlockFieldsEnum::FINAL_REWARD => WordFormatters::formatSum($bid->final_reward),
                DocumentBlockFieldsEnum::FINAL_REWARD_PERCENT => WordFormatters::formatSum($bid->final_reward_percent),
                DocumentBlockFieldsEnum::FINAL_COMMISSION => WordFormatters::formatSum($bid->final_commission),
                DocumentBlockFieldsEnum::RELEASE_DATE => Carbon::parse($bid->release_date)->format('d.m.Y'),
            ];
        }
        return $replacements;
    }
}
