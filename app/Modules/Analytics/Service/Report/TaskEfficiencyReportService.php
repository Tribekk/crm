<?php

namespace App\Modules\Analytics\Service\Report;

use App\Modules\Tasks\Service\EstimateParser;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class TaskEfficiencyReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30, 30, 20, 20, 20, 20, 20, 20,
    ];

    protected array $headers = [[
        'РОП',
        'МОП',
        'Кол-во сделок',
        'Кол-во часов',
        'Кол-во сделок выданных',
        'Кол-во часов для выданных сделок',
        'Кол-во сделок не выданных',
        'Кол-во часов для не выданных сделок',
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
                $item->leader_fio,
                $item->user_fio,
                $item->deals_count ?? 0,
                (new EstimateParser())->stopwatchByMinutes($item->lead_time_in_minutes ?? 0),
                $item->deals_paid_count ?? 0,
                (new EstimateParser())->stopwatchByMinutes($item->lead_time_paid_in_minutes ?? 0),
                $item->deals_work_count ?? 0,
                (new EstimateParser())->stopwatchByMinutes($item->lead_time_work_in_minutes ?? 0),
            ], $this->bodyStyle);
        }

        $this->writer->close();
    }
}
