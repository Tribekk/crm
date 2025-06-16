<?php

namespace App\Modules\Analytics\Service\Report;

use App\Modules\Tasks\Service\EstimateParser;
use Carbon\Carbon;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class TaskSummaryReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30, 20, 20, 20, 20, 20, 20, 20, 20, 20, 20
    ];

    protected array $headers = [[]];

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
        $this->setHead($data);
        $this->addHead();

        foreach ($data['items'] as $curator) {
            $actualEstimatePercent = (float)$curator['actual_estimate_percent'];
            $percentWithoutErrors = (float)$curator['percent_without_errors'];
            $dangerStyle = (new Style())
                ->setFontSize(11)
                ->setFormat('0.00')
                ->setBackgroundColor(Color::rgb(240, 240, 240))
                ->setFontColor(Color::rgb(165, 56, 57));
            $row = [
                ['value' => $curator['fio']],
                ['value' => ''],
                ['value' => ''],
                ['value' => ''],
                ['value' => (new EstimateParser())->stopwatchByMinutes((float)($curator['estimate'] ?? 0))],
                ['value' => (new EstimateParser())->stopwatchByMinutes((float)($curator['actual_time'] ?? 0))],
                ['value' => $actualEstimatePercent, 'style' => $actualEstimatePercent > 10 ? $dangerStyle : $this->subTotalStyle],
                ['value' => (float)$curator['count']],
                ['value' => (float)$curator['count_with_errors']],
                ['value' => $percentWithoutErrors, 'style' => $percentWithoutErrors < 90 ? $dangerStyle : $this->subTotalStyle],
                ['value' => (float)$curator['tasks_24_count']],
            ];
            $this->addRows([$row], $this->subTotalStyle);

            foreach ($curator['persons'] as $user) {
                $actualEstimatePercent = (float)$user['actual_estimate_percent'];
                $percentWithoutErrors = (float)$user['percent_without_errors'];
                $dangerStyle = (new Style())
                    ->setFontSize(11)
                    ->setFormat('0.00')
                    ->setFontColor(Color::rgb(165, 56, 57));
                $row = [
                    ['value' => $user['fio']],
                    ['value' => (float)$user['rate_time_month']],
                    ['value' => (float)$user['deviation']],
                    ['value' => (float)$user['rate_time_period']],
                    ['value' => (new EstimateParser())->stopwatchByMinutes((float)($user['estimate'] ?? 0))],
                    ['value' => (new EstimateParser())->stopwatchByMinutes((float)($user['actual_time'] ?? 0))],
                    ['value' => $actualEstimatePercent, 'style' => $actualEstimatePercent > 10 ? $dangerStyle : $this->bodyStyle],
                    ['value' => (float)$user['count']],
                    ['value' => (float)$user['count_with_errors']],
                    ['value' => $percentWithoutErrors, 'style' => $percentWithoutErrors < 90 ? $dangerStyle : $this->bodyStyle],
                    ['value' => (float)$user['tasks_24_count']],
                ];
                $this->addRows([$row], $this->bodyStyle);
            }
        }

        $actualEstimatePercent = (float)$data['actual_estimate_percent'];
        $percentWithoutErrors = (float)$data['percent_without_errors'];
        $dangerStyle = (new Style())
            ->setFontSize(11)
            ->setFormat('0.00')
            ->setFontBold()
            ->setFontColor(Color::rgb(165, 56, 57))
            ->setBackgroundColor(Color::rgb(220, 220, 220));

        $row = [
            ['value' => 'ИТОГО'],
            ['value' => ''],
            ['value' => ''],
            ['value' => ''],
            ['value' => (new EstimateParser())->stopwatchByMinutes((float)($data['estimate'] ?? 0))],
            ['value' => (new EstimateParser())->stopwatchByMinutes((float)($data['actual_time'] ?? 0))],
            ['value' => $actualEstimatePercent, 'style' => $actualEstimatePercent > 10 ? $dangerStyle : $this->totalStyle],
            ['value' => (float)$data['count']],
            ['value' => (float)$data['count_with_errors']],
            ['value' => $percentWithoutErrors, 'style' => $percentWithoutErrors < 90 ? $dangerStyle : $this->totalStyle],
            ['value' => (float)$data['tasks_24_count']],
        ];
        $this->addRows([$row], $this->totalStyle);

        $this->writer->close();
    }

    /**
     * Генерируем заголовки
     *
     * @param array $data
     *
     * @return void
     */
    protected function setHead(array $data): void
    {
        $this->headers = [[
            'Куратор/Аналитик',
            'Норма часов за месяц(ы)',
            'Не хватает до нормы',
            'Норма часов на ' . Carbon::parse($data['to'])->format('d.m'),
            'Время, план',
            'Время, факт',
            'План/факт',
            'Задачи, шт',
            'Задач с ошибками, шт',
            'Доля задач без ошибок',
            'Не за 24ч, шт'
        ]];
    }
}
