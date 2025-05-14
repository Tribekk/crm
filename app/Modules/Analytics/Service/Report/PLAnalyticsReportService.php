<?php

namespace App\Modules\Analytics\Service\Report;

use App\Modules\Crm\Enums\DealAgentPaymentStatus;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealIssuedChannel;
use App\Modules\Crm\Enums\DealProductType;
use App\Modules\Crm\Enums\DealProfileType;
use App\Modules\Crm\Enums\DealSourceType;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class PLAnalyticsReportService extends AbstractAnalyticsReportService
{
    protected array $width = [];

    protected array $headers = [];

    /**
     * Скачать отчет
     *
     * @param array  $data
     * @param string $name
     *
     * @throws IOException
     * @throws WriterNotOpenedException
     */
    public function download(array $data, string $name): void
    {
        $this->setFilename($name);
        $this->writer->openToBrowser($this->filename);

        $maxAgentCount = $this->maxAgentsCount($data['items']);

        $this->columnsWidth($maxAgentCount);
        $this->setColumnsWidth();

        $this->setHeader($maxAgentCount);
        $this->addHead();

        foreach ($data['items'] as $item) {
            $row = $this->getRow($item, $maxAgentCount);
            $this->addRow($row, $this->bodyStyle);
        }

        $total = $this->getTotalRow($data['total'], $maxAgentCount);
        $this->addRow($total, $this->totalStyle);

        $this->writer->close();
    }

    private function maxAgentsCount(Collection $data)
    {
        return max($data->map(fn($item) => count($item['agents']))->toArray());
    }

    /**
     * @param int $maxAgentCount
     *
     * @return void
     */
    private function columnsWidth(int $maxAgentCount): void
    {
        $this->width = [
            20, 30, 20, 15, 15, 15,
            15, 15, 20, 20, 20, 25
        ];
        for ($i = 0; $i < $maxAgentCount; $i++) {
            $this->width = array_merge($this->width, [
                20, 20, 20
            ]);
        }
        $this->width = array_merge($this->width, [
            20, 20, 20, 20, 20, 20, 50
        ]);
    }

    /**
     * @param int $maxAgentCount
     *
     * @return void
     */
    private function setHeader(int $maxAgentCount): void
    {
        $header = [
            "Период", "Компания", "ИНН",
            "Продукт", "Дата выдачи продукта", "Банк/портал", "ЛК выдачи", "Сумма, руб.", "Тариф на банк/портал, руб.",
            "Сумма комиссионного вознаграждения, руб.", "Источник поступления заявки", "Первичная/повторная сделка",
        ];
        for ($i = 0; $i < $maxAgentCount; $i++) {
            $header = array_merge($header, [
                "Наименование агента/клиента", "Комиссионное вознаграждение агента/клиента, руб.", "Статус оплаты агенту/клиенту",
            ]);
        }
        $header = array_merge($header, [
            "Доход ФКЦ, руб.", "ФИО Менеджера", "ЗП Менеджера, руб.",
            "ФИО Руководителя", "ЗП РОП, руб.", "Доходы компании, руб.",
            "Комментарий"
        ]);
        $this->headers = [$header];
    }

    /**
     * Добавляет строку таблицы
     *
     * @param array $item
     * @param int   $maxAgentCount
     *
     * @return array
     */
    private function getRow(array $item, int $maxAgentCount): array
    {
        $row = [
            Carbon::parse($item['period'])->format('m.Y'),
            $item['full_name'],
            $item['inn'],
            $item['product_type'] ? DealProductType::from($item['product_type'])->getTitle() : '-',
            Carbon::parse($item['paid_for'])->format('d.m.Y'),
            $item['issued_channel'] ? DealIssuedChannel::from($item['issued_channel'])->getTitle() : '-',
            $item['profile_type'] ? DealProfileType::from($item['profile_type'])->getTitle() : '-',
            (float)($item['sum'] ?? 0),
            (float)($item['rate'] ?? 0),
            (float)($item['commission'] ?? 0),
            $item['source_type'] ? DealSourceType::from($item['source_type'])->getTitle() : '-',
            $item['client_type'] === DealClientType::PAYMENT_PERFORMED->value ? 'повтор' : '',
        ];
        for ($i = 0; $i < $maxAgentCount; $i++) {
            $row = array_merge($row, [
                $item['agents'][$i]['agent_name'] ?? '',
                (float)($item['agents'][$i]['agent_commission'] ?? 0),
                !empty($item['agents'][$i]['payment_status'] ?? null) ? DealAgentPaymentStatus::from($item['agents'][$i]['payment_status'])->getTitle() : '',
            ]);
        }
        return array_merge($row, [
            (float)($item['income'] ?? 0),
            $item['manager_fio'],
            (float)($item['income_manager'] ?? 0),
            $item['leader_fio'],
            (float)($item['income_leader'] ?? 0),
            (float)($item['company_income'] ?? 0),
            $item['accounting_comment']
        ]);
    }

    /**
     * Добавляет строку итогов таблицы
     *
     * @param array $total
     * @param int   $maxAgentCount
     *
     * @return array
     */
    private function getTotalRow(array $total, int $maxAgentCount): array
    {
        $row = [
            'ИТОГО', '', '', '', '', '', '',
            (float)($total['sum'] ?? 0),
            (float)($total['rate'] ?? 0),
            (float)($total['commission'] ?? 0),
            '', '',
        ];
        for ($i = 0; $i < $maxAgentCount; $i++) {
            $row = array_merge($row, ['', '', '']);
        }
        return array_merge($row, [
            (float)($total['income'] ?? 0),
            '',
            (float)($total['income_manager'] ?? 0),
            '',
            (float)($total['income_leader'] ?? 0),
            (float)($total['company_income'] ?? 0),
        ]);
    }
}
