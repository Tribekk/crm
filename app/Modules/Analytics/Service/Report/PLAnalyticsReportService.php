<?php

namespace App\Modules\Analytics\Service\Report;

use App\Crm\Enums\DealClientType;
use App\Crm\Enums\DealIssuedChannel;
use App\Crm\Enums\DealProductType;
use App\Crm\Enums\DealProfileType;
use App\Crm\Enums\DealSourceType;
use App\Enums\BankEnum;
use App\Enums\PortalEnum;
use Carbon\Carbon;
use OpenSpout\Common\Exception\InvalidArgumentException;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class PLAnalyticsReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        20, 30, 20,
        15, 15, 15, 15, 15, 20,
        20, 20, 20, 20, 25, 15,
        20, 20, 20, 20, 20, 20
    ];

    protected array $headers = [
        [
            "Период", "Компания", "ИНН",
            "Продукт", "Дата выдачи продукта", "Банк/портал", "ЛК выдачи", "Сумма, руб.", "Тариф на банк/портал, руб.",
            "Сумма комиссионного вознаграждения, руб.", "Источник поступления заявки", "Наименование агента/клиента",
            "Первичная/повторная сделка", "Комиссионное вознаграждение агента/клиента, руб.",
            "Статус оплаты агенту/клиенту",
            "Доход ФКЦ, руб.", "ФИО Менеджера", "ЗП Менеджера, руб.", "ФИО Руководителя", "ЗП РОП, руб.", "Доходы компании, руб."
        ],
    ];

    /**
     * Скачать отчет
     *
     * @param array  $data
     * @param string $name
     *
     * @throws IOException
     * @throws InvalidArgumentException
     * @throws WriterNotOpenedException
     */
    public function download(array $data, string $name): void
    {
        $this->setFilename($name);
        $this->writer->openToBrowser($this->filename);
        $this->setColumnsWidth();
        $this->addHead();

        foreach ($data as $item) {
            $this->addRow([
                Carbon::parse($item->period)->format('m.Y'),
                $item->full_name,
                $item->inn,
                $item->product_type ? DealProductType::from($item->product_type)->getTitle() : '-',
                Carbon::parse($item->paid_for)->format('d.m.Y'),
                $this->getIssued($item),
                $item->profile_type ? DealProfileType::from($item->profile_type)->getTitle() : '-',
                $item->sum,
                $item->rate,
                $item->commission,
                $item->source_type ? DealSourceType::from($item->source_type)->getTitle() : '-',
                $item->agent_fio,
                $item->client_type === DealClientType::PAYMENT_PERFORMED ? 'повтор' : '',
                $item->manager_commission,
                $item->paid_state,
                $item->income,
                $item->manager_fio,
                $item->manager_income,
                $item->leader_fio,
                $item->leader_income,
                $item->company_income
            ], $this->bodyStyle);
        }
        $this->writer->close();
    }

    /**
     * @param $item
     *
     * @return string
     */
    private function getIssued($item): string
    {
        return match ($item->issued_channel) {
            DealIssuedChannel::AGENT->value => DealIssuedChannel::AGENT->getTitle(),
            DealIssuedChannel::BANK->value => ($item->issued_bank ? BankEnum::from($item->issued_bank)->title() : '-'),
            DealIssuedChannel::PORTAL->value => ($item->issued_portal ? PortalEnum::from($item->issued_portal)->title() : '-'),
            default => '-',
        };
    }
}
