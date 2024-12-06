<?php

namespace App\Modules\Analytics\Service\Report;

use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Exception\InvalidArgumentException;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class AdvertisingTrafficAnalyticsReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30,
        15, 25, 20, 25, 25, 25,
        12, 25, 25,
        20, 25, 25, 25,
        20, 25, 25,
    ];

    protected array $headers = [
        [
            'Подразделение / Менеджер',
            "Новые заявки,\nКол-во", "Новые заявки,\nСумма БГ + сумма кредита",
            "Созданные роботом,\nКол-во", "Созданные роботом,\nСумма БГ + сумма кредита",
            "Созданные менеджером,\nКол-во", "Созданные менеджером,\nСумма БГ + сумма кредита",
            "Выданные,\nКол-во", "Выданные,\nСумма БГ + сумма кредита", "Выданные,\nСумма бюджета",
            "Первичная выдача,\nКол-во", "Первичная выдача,\nКонверсия", "Первичная выдача,\nСумма БГ + сумма кредита", "Первичная выдача,\nСумма бюджета",
            "Повторная выдача,\nКол-во", "Повторная выдача,\nСумма БГ + сумма кредита", "Повторная выдача,\nСумма бюджета",
        ],
    ];

    /**
     * Скачать отчет
     *
     * @param array  $data
     * @param string $name
     *
     * @throws IOException
     * @throws InvalidArgumentException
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
                // новые заявки
                $department['deals_count'], $department['deals_exec_credit_sum'],
                $department['deals_robot_count'], $department['deals_robot_exec_credit_sum'],
                $department['deals_manager_count'], $department['deals_manager_exec_credit_sum'],
                // выданные
                $department['deals_paid_count'], $department['deals_paid_exec_credit_sum'], $department['deals_paid_budget_company'],
                $department['deals_paid_new_returned_client_count'], $department['deals_paid_new_returned_client_conversion'], $department['deals_paid_new_returned_client_exec_credit_sum'], $department['deals_paid_new_returned_client_budget_company'],
                $department['deals_paid_payment_performed_count'], $department['deals_paid_payment_performed_exec_credit_sum'], $department['deals_paid_payment_performed_budget_company'],
            ];
            $this->addRow($row, $this->totalDepartmentStyle);

            foreach ($department['items'] as $manager) {
                $manager = (array)$manager;
                $row = [
                    $manager['title'] ?? 'Менеджер не указан',
                    // новые заявки
                    $manager['deals_count'], $manager['deals_exec_credit_sum'],
                    $manager['deals_robot_count'], $manager['deals_robot_exec_credit_sum'],
                    $manager['deals_manager_count'], $manager['deals_manager_exec_credit_sum'],
                    // выданные
                    $manager['deals_paid_count'], $manager['deals_paid_exec_credit_sum'], $manager['deals_paid_budget_company'],
                    $manager['deals_paid_new_returned_client_count'], $manager['deals_paid_new_returned_client_conversion'], $manager['deals_paid_new_returned_client_exec_credit_sum'], $manager['deals_paid_new_returned_client_budget_company'],
                    $manager['deals_paid_payment_performed_count'], $manager['deals_paid_payment_performed_exec_credit_sum'], $manager['deals_paid_payment_performed_budget_company'],
                ];
                $this->addRow($row, $this->bodyStyle);
            }
        }

        $row = [
            'ВСЕГО ПО КОМПАНИИ',
            // новые заявки
            $data['deals_count'], $data['deals_exec_credit_sum'],
            $data['deals_robot_count'], $data['deals_robot_exec_credit_sum'],
            $data['deals_manager_count'], $data['deals_manager_exec_credit_sum'],
            // выданные
            $data['deals_paid_count'], $data['deals_paid_exec_credit_sum'], $data['deals_paid_budget_company'],
            $data['deals_paid_new_returned_client_count'], $data['deals_paid_new_returned_client_conversion'], $data['deals_paid_new_returned_client_exec_credit_sum'], $data['deals_paid_new_returned_client_budget_company'],
            $data['deals_paid_payment_performed_count'], $data['deals_paid_payment_performed_exec_credit_sum'], $data['deals_paid_payment_performed_budget_company'],
        ];
        $this->addRow($row, $this->totalStyle);

        $this->writer->close();
    }
}
