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
use Illuminate\Support\Facades\Log;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class DepartmentIncomeReportService extends AbstractAnalyticsReportService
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

        $this->columnsWidth($data['total']['items']);
        $this->setColumnsWidth();

        $this->setHeader($data['total']['items']);
        $this->addHead();

        foreach ($data['items'] as $item) {
            $row = [
                Carbon::parse($item['from'])->format('d.m.Y')
                . ' - ' . Carbon::parse($item['to'])->format('d.m.Y'),
                'план',
            ];
            foreach ($data['total']['items'] as $id => $leader) {
                $row[] = $item['items'][$id]->income_plan;
            }
            $row[] = $item['total']['income_plan'];
            $this->addRow($row, $this->bodyStyle);

            $row = ['', 'факт'];
            foreach ($data['total']['items'] as $id => $leader) {
                $row[] = $item['items'][$id]->income;
            }
            $row[] = $item['total']['income'];
            $this->addRow($row, $this->bodyStyle);

            $row = ['', 'отклонение'];
            foreach ($data['total']['items'] as $id => $leader) {
                $row[] = $item['items'][$id]->deviation;
            }
            $row[] = $item['total']['deviation'];
            $this->addRow($row, $this->bodyStyle);
        }

        $row = ['МЕСЯЦ', 'план'];
        foreach ($data['total']['items'] as $leader) {
            $row[] = $leader->income_plan;
        }
        $row[] = $data['total']['total']['income_plan'];
        $this->addRow($row, $this->totalStyle);

        $row = ['', 'факт'];
        foreach ($data['total']['items'] as $leader) {
            $row[] = $leader->income;
        }
        $row[] = $data['total']['total']['income'];
        $this->addRow($row, $this->totalStyle);

        $row = ['', 'отклонение'];
        foreach ($data['total']['items'] as $leader) {
            $row[] = $leader->deviation;
        }
        $row[] = $data['total']['total']['deviation'];
        $this->addRow($row, $this->totalStyle);

        $this->writer->close();
    }

    private function maxAgentsCount(Collection $data)
    {
        return max($data->map(fn($item) => count($item['agents']))->toArray());
    }

    /**
     * @param Collection $items
     *
     * @return void
     */
    private function columnsWidth(Collection $items): void
    {
        $this->width = [30, 20];
        for ($i = 0; $i < $items->count(); $i++) {
            $this->width[] = 25;
        }
        $this->width[] = 25;
    }

    /**
     * @param Collection $items
     *
     * @return void
     */
    private function setHeader(Collection $items): void
    {
        $header = ["Дата", "План/факт"];
        foreach ($items as $item) {
            $header[] = $item->fio;
        }
        $header[] = 'Итого';
        $this->headers = [$header];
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
