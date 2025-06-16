<?php

namespace App\Modules\Analytics\Service\Report;

use App\Modules\Tasks\Service\EstimateParser;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class BoSummaryReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30,
        15,
        20,
        20,
        20,
        20
    ];

    protected array $headers = [[
        'Аналитик',
        'Количество задач',
        'Отработано часов',
        'Норма часов',
        'Отклонение, ч',
        'Отклонение, %',
    ]];

    /**
     * Выгрузка отчета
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
                $item['user_fio'],
                $item['task_count'],
                (new EstimateParser())->stopwatchByMinutes((float)($item['worked_minutes'] ?? 0)),
                $item['rate_hours'],
                (new EstimateParser())->stopwatchByMinutes((float)($item['deviation_minutes'] ?? 0)),
                $item['deviation_percent']
            ], $this->bodyStyle);
        }

        $this->writer->close();
    }
}
