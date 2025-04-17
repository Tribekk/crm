<?php

namespace App\Modules\Analytics\Service\Report;

use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class ErrorReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30, 30, 20, 20, 20
    ];

    protected array $headers = [[
        'Куратор',
        'Аналитик',
        'Количество закрытых задач',
        'Количество задач с ошибками',
        '% без ошибок',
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

        $items = collect($data)
            ->map(function($row) {
                $successStyle = (new Style())
                    ->setFontSize(11)
                    ->setFormat('0.00')
                    ->setFontColor(Color::rgb(86, 147, 53));
                $dangerStyle = (new Style())
                    ->setFontSize(11)
                    ->setFormat('0.00')
                    ->setFontColor(Color::rgb(165, 56, 57));
                $percent = (float)$row->percent;
                return [
                    ['value' => $row->curator_fio],
                    ['value' => $row->fio],
                    ['value' => $row->count],
                    ['value' => $row->with_errors_count],
                    ['value' => $percent, 'style' => $percent < 90 ? $dangerStyle : $successStyle],
                ];
            })
            ->toArray();
        $this->addRows($items, $this->bodyStyle);

        $this->writer->close();
    }
}
