<?php

namespace App\Modules\Analytics\Service\Report;

use App\Modules\Crm\Enums\DealIssuedChannel;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class AgentsIncomeReportService extends AbstractAnalyticsReportService
{
    protected array $width = [20, 40, 30, 20, 20, 50];

    protected array $headers = [[
        "Период",
        "Компания",
        "ИНН",
        "Сумма БГ",
        "Доход",
        "Агент",
    ]];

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
        $this->setColumnsWidth();
        $this->addHead();

        foreach ($data['items'] as $item) {
            $this->addRow([
                $item->date,
                $item->short_name,
                $item->inn,
                (float)($item->exec_sum ?? 0),
                (float)($item->income ?? 0),
                $item->agent_name,
            ], $this->bodyStyle);
        }

        $this->addRow([
            '',
            'ИТОГО',
            '',
            (float)($data['total']['exec_sum'] ?? 0),
            (float)($data['total']['income'] ?? 0),
            ''
        ], $this->totalStyle);

        $this->writer->close();
    }
}
