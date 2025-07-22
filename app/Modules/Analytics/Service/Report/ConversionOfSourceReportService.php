<?php

namespace App\Modules\Analytics\Service\Report;

use OpenSpout\Common\Exception\InvalidArgumentException;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class ConversionOfSourceReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30,
        15, 25, 25,
        15, 25, 25,
        15, 25, 25,
        25,
    ];

    protected array $headers = [
        [
            'Подразделение / Менеджер',
            "Создано,\nКол-во", "Создано,\nСумма БГ", "Создано,\nпредварительный бюджет",
            "Выдано,\nКол-во", "Выдано,\nСумма БГ", "Выдано,\nпредварительный бюджет",
            "Конверсия,\nКол-во", "Конверсия,\nСумма БГ", "Конверсия,\nпредварительный бюджет",
            "Бюджет",
        ],
    ];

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

        foreach ($data['items'] as $department) {
            $row = [
                $department['title'],
                $department['deals_count'], $department['deals_exec_sum'], $department['deals_preliminary_budget'],
                $department['paid_deals_count'], $department['paid_deals_exec_sum'], $department['paid_deals_preliminary_budget'],
                $department['conversion_count'], $department['conversion_exec_sum'], $department['conversion_preliminary_budget'],
            ];
            $this->addRow($row, $this->subTotalStyle);

            foreach ($department['items'] as $manager) {
                $manager = (array)$manager;
                $row = [
                    $manager['title'] ?? 'Менеджер не указан',
                    $manager['deals_count'], $manager['deals_exec_sum'], $manager['deals_preliminary_budget'],
                    $manager['paid_deals_count'], $manager['paid_deals_exec_sum'], $manager['paid_deals_preliminary_budget'],
                    $manager['conversion_count'], $manager['conversion_exec_sum'], $manager['conversion_preliminary_budget'],
                ];
                $this->addRow($row, $this->bodyStyle);
            }
        }

        $row = [
            'ВСЕГО ПО КОМПАНИИ',
            $data['deals_count'], $data['deals_exec_sum'], $data['deals_preliminary_budget'],
            $data['paid_deals_count'], $data['paid_deals_exec_sum'], $data['paid_deals_preliminary_budget'],
            $data['conversion_count'], $data['conversion_exec_sum'], $data['conversion_preliminary_budget'],
        ];
        $this->addRow($row, $this->totalStyle);

        $this->writer->close();
    }
}
