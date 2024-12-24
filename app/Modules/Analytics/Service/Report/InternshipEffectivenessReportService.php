<?php

namespace App\Modules\Analytics\Service\Report;

use App\Crm\Enums\DealIssuedChannel;
use Carbon\Carbon;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Exception\InvalidArgumentException;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;

class InternshipEffectivenessReportService extends AbstractAnalyticsReportService
{
    protected array $width = [40, 20, 15, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20];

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
        $this->setColumnsWidth();
        $this->setHeader($data);
        $this->addHead();

        foreach ($data['managers'] as $item) {
            $row = [
                $item['fio'],
                Carbon::parse($item['dateEmployment'])->format('d.m.Y'),
                $item['months'],
                $item['netIncomeTotal'],
                $item['netIncomeAvg'],
            ];
            foreach ($data['periods'] as $period) {
                $row[] = $item['items'][$period['period']]['isWorked']
                    ? $item['items'][$period['period']]['netIncome']
                    : '';
            }
            $row = array_merge($row, [
                $item['stage2'],
                $item['stage3'],
                $item['stage4'],
            ]);
            $this->addRow($row, $this->bodyStyle);
        }

        $this->writer->close();
    }

    /**
     * @param array $data
     *
     * @return void
     */
    public function setHeader(array $data): void
    {
        $headers = [
            "ФИО",
            "Дата приема на работу",
            "Кол-во месяцев",
            "Общ. доход, руб.",
            "Средняя, руб.",
        ];
        foreach ($data['periods'] as $period) {
            $headers[] = $period['title'];
        }
        $headers = array_merge($headers, [
            "Средняя 2 этап, руб.",
            "Средняя 3 этап, руб.",
            "Средняя 4 этап, руб.",
        ]);
        $this->headers[] = $headers;
    }
}
