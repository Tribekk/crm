<?php

namespace App\Modules\Analytics\Service\Report;

use App\Modules\Tasks\Service\EstimateParser;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class ProductionStandardHoursReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30, 30, 20, 20, 20, 20
    ];

    protected array $headers = [[
        'Куратор',
        'Аналитик',
        'Норма часов',
        'Отработанное время',
        'Отклонение, ч',
        'Отклонение, %',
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

        foreach ($data as $item) {
            $this->addRow([
                $item['curator_fio'],
                $item['user_fio'],
                $item['rate_time_in_hours'] ?? 0,
                (new EstimateParser())->stopwatchByMinutes($item['lead_time'] ?? 0),
                (new EstimateParser())->stopwatchByMinutes($item['deviation_in_minutes'] ?? 0),
                $item['deviation_in_percent']
            ], $this->bodyStyle);
        }

        $this->writer->close();
    }
}
