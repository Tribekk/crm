<?php

namespace App\Modules\Analytics\Service\Report;

use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class ProductionStandardHoursReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30, 20, 20, 20,
    ];

    protected array $headers = [[
        'ФИО куратора',
        'Кол-во закрытых задач',
        'Кол-во закрытых задач за 24 часа',
        'Доля закрытых за 24 часа задач, %',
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
                $item->curators_fio,
                $item->closed_tasks_count ?? 0,
                $item->closed_tasks_24_count ?? 0,
                $item->closed_tasks_percent ?? 0,
            ], $this->bodyStyle);
        }

        $this->writer->close();
    }
}
