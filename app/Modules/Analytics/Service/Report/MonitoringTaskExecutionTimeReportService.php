<?php

namespace App\Modules\Analytics\Service\Report;

use App\Modules\Tasks\Service\EstimateParser;
use Carbon\Carbon;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class MonitoringTaskExecutionTimeReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30, 40, 20,
        30, 30, 30, 30,
        20, 30, 30, 30,
        20, 20, 20
    ];

    protected array $headers = [[
        'Сделка',
        'Компания',
        'ИНН',
        'Менеджер',
        'РОП',
        'Куратор',
        'Аналитик',
        'Тип задачи',
        'Время постановки задачи',
        'Взята в работу',
        'Закрыта',
        'Общее затраченное время',
        'План',
        'Фактическое время выполнения',
        'Время проверки',
        'Закрытые за 24 часа',
        'Результат по сделке',
        'Бюджет по сделке',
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
                $item->deal_title,
                $item->full_name,
                $item->inn,
                $item->authors_fio,
                $item->author_leaders_fio,
                $item->responsible_curator_fio,
                $item->responsible_fio,
                $item->task_types_title,
                $item->responsible_date ? Carbon::parse($item->responsible_date)->format('d.m.Y H:i:s') : '',
                $item->start_date ? Carbon::parse($item->start_date)->format('d.m.Y H:i:s') : '',
                $item->finish_date ? Carbon::parse($item->finish_date)->format('d.m.Y H:i:s') : '',
                $item->lead_time ? (new EstimateParser())->toString($item->lead_time) : '',
                $item->estimate ? (new EstimateParser())->toString($item->estimate) : '',
                $item->lead_time_fact ? (new EstimateParser())->toString($item->lead_time_fact) : '',
                $item->check_time_fact ? (new EstimateParser())->toString($item->check_time_fact) : '',
                $item->is_closed_24 ? 'Да' : 'Нет',
                $item->is_paid ? 'Выдана' : 'Не выдана',
                $item->budget_company,
            ], $this->bodyStyle);
        }

        $this->writer->close();
    }
}
