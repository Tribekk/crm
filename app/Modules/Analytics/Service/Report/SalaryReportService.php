<?php

namespace App\Modules\Analytics\Service\Report;

use App\Modules\Personnel\Enums\SalaryType;
use App\Modules\Tasks\Service\EstimateParser;
use Carbon\Carbon;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class SalaryReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30, 20, 20, 20, 20, 20, 20, 20
    ];

    protected array $headers = [[
        'ФИО',
        'З/п',
        'Аванс',
        'Дата выплаты',
        'Оф. з/п',
        'Остаток',
        'Выплачено',
        'Дата выплаты',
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

        foreach ($data['items'] as $items) {
            foreach ($items as $item) {
                $style = $this->bodyStyle;
                if ($item->type === SalaryType::FIXED->value) {
                    $style = (new Style())->setFontSize(11)
                        ->setFormat('0.00')
                        ->setBackgroundColor(Color::rgb(255, 211, 154));
                }
                $this->addRow([
                    $item->fio,
                    (float)($item->salary ?? 0),
                    (float)($item->advance ?? 0),
                    $item->advance_paid_for ? Carbon::parse($item->advance_paid_for)->format('d.m.Y') : '',
                    (float)($item->official_salary ?? 0),
                    (float)($item->balance ?? 0),
                    (float)($item->paid ?? 0),
                    $item->paid_for ? Carbon::parse($item->paid_for)->format('d.m.Y') : '',
                ], $style);
            }
        }

        $this->addRow([
            'ИТОГО',
            (float)($data['total']['salary'] ?? 0),
            (float)($data['total']['advance'] ?? 0),
            '',
            (float)($data['total']['official_salary'] ?? 0),
            (float)($data['total']['balance'] ?? 0),
            (float)($data['total']['paid'] ?? 0),
            '',
        ], $this->totalStyle);

        $this->writer->close();
    }
}
