<?php

namespace App\Modules\Analytics\Service\Report;

use App\Modules\Tasks\Service\EstimateParser;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class PlanFactReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30, 30, 20, 20, 20, 20, 20
    ];

    protected array $headers = [[
        'Куратор отдела аналитики',
        'Аналитик',
        'Кол-во закрытых задач',
        'Время плановое, итого',
        'Время фактическое, итого',
        'Отклонение, ч.',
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
                $item->curator_fio,
                $item->user_fio,
                $item->count ?? 0,
                $item->estimate ? (new EstimateParser())->toString($item->estimate) : '',
                $item->lead_time ? (new EstimateParser())->toString($item->lead_time) : '',
                round($item->deviation_in_hours ?? 0, 2),
                round($item->deviation_percent ?? 0, 2),
            ], $this->bodyStyle);
        }

        $this->writer->close();
    }
}
