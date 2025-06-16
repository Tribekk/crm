<?php

namespace App\Modules\Analytics\Service\Report;

use App\Modules\Tasks\Service\EstimateParser;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class CompaniesAnalyticsReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30, 30, 30, 30, 20, 20
    ];

    protected array $headers = [[
        'ИНН',
        'Компания',
        'РОП',
        'МОП',
        'Время фактическое',
        'Выдана?',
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
                $item->inn,
                $item->short_name,
                $item->leader_fio,
                $item->manager_fio,
                (new EstimateParser())->stopwatchByMinutes($item->counted_minutes ?? 0),
                $item->is_paid === true ? 'Да' : 'Нет'
            ], $this->bodyStyle);
        }

        $this->writer->close();
    }
}
