<?php

namespace App\Modules\Analytics\Service\Report;

use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class RevenueAnalyticsReportService extends AbstractAnalyticsReportService
{
    protected array $width = [30, 20, 20, 20, 20, 20, 20];

    protected array $headers = [[
        "МОП",
        "Общее кол-во сделок",
        "Выручка на компанию, руб.",
        "Средняя выручка за 3 мес., руб.",
        "До вступления в банк, руб.",
        "% по сделкам",
        "Выручка на комп. за полугодие, руб.",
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
                $item->fio,
                $item->month_count ?? 0,
                $item->month_income ?? 0,
                $item->avg_three_months_income ?? 0,
                $item->left_net_income ?? 0,
                $item->percent ?? 0,
                $item->half_year_net_income ?? 0,
            ], $this->bodyStyle);
        }
        $this->writer->close();
    }
}
