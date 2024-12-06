<?php

namespace App\Modules\Analytics\Service\Report;

use OpenSpout\Common\Exception\InvalidArgumentException;
use OpenSpout\Common\Exception\IOException;
use OpenSpout\Writer\Exception\WriterNotOpenedException;

class CreatedBidsAnalyticsReportService extends AbstractAnalyticsReportService
{
    protected array $width = [
        30,
        10, 20, 20, 20,
        15, 20, 20, 20,
        15, 20, 20, 20,
        15, 20, 20, 20, // 17
        22, 22, 15, 20, 15, 22, 15, 20, 15, 20, // 27
        20, 20, 25, 25, 25, 25, 20, 25, 20, 25, 20, 25, // 39
        15, 20, 15, 20, 15, 20, 15, 20, 20, 20, // 49
    ];

    protected array $headers = [
        [
            "Подразделение / Менеджер",
            "Все заявки,\nКол-во", "Все заявки,\nСумма БГ", "Все заявки,\nСумма кредита", "Все заявки,\nБюджет",
            "Была оплата,\nКол-во", "Была оплата,\nСумма БГ", "Была оплата,\nСумма кредита", "Была оплата,\nБюджет",
            "Вернувшийся,\nКол-во", "Вернувшийся,\nСумма БГ", "Вернувшийся,\nСумма кредита", "Вернувшийся,\nБюджет",
            "Новые клиенты,\nКол-во", "Новые клиенты,\nСумма БГ", "Новые клиенты,\nСумма кредита", "Новые клиенты,\nБюджет",
            "Продукт: 44 ФЗ / 615 ФЗ,\nКол-во", "Продукт: 44 ФЗ / 615 ФЗ,\nБюджет",
            "Продукт: 223 ФЗ,\nКол-во", "Продукт: 223 ФЗ,\nБюджет",
            "Продукт: КБГ,\nКол-во", "Продукт: КБГ,\nБюджет",
            "Продукт: Кредит,\nКол-во", "Продукт: Кредит,\nБюджет",
            "Продукт: ТЗ,\nКол-во", "Продукт: ТЗ,\nБюджет",
            "Источник: Агенты,\nКол-во", "Источник: Агенты,\nБюджет",
            "Источник: Рекомендация,\nКол-во", "Источник: Рекомендация,\nБюджет",
            "Источник: Холодный обзвон,\nКол-во", "Источник: Холодный обзвон,\nБюджет",
            "Источник: Прямой,\nКол-во", "Источник: Прямой,\nБюджет",
            "Источник: Вход,\nКол-во", "Источник: Вход,\nБюджет",
            "Источник: ТС,\nКол-во", "Источник: ТС,\nБюджет",
            "До 1 млн. руб,\nКол-во", "До 1 млн. руб,\nБюджет",
            "До 10 млн. руб,\nКол-во", "До 10 млн. руб,\nБюджет",
            "До 30 млн. руб,\nКол-во", "До 30 млн. руб,\nБюджет",
            "До 50 млн. руб,\nКол-во", "До 50 млн. руб,\nБюджет",
            "Более 50 млн. руб,\nКол-во", "Более 50 млн. руб,\nБюджет",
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
                // все заявки
                $department['deals_count'], $department['deals_exec_sum'], $department['deals_credit_sum'], $department['deals_budget_company'],
                // была оплата
                $department['deals_payment_performed_count'], $department['deals_payment_performed_exec_sum'], $department['deals_payment_performed_credit_sum'], $department['deals_payment_performed_budget_company'],
                // вернувшийся
                $department['deals_returned_client_count'], $department['deals_returned_client_exec_sum'], $department['deals_returned_client_credit_sum'], $department['deals_returned_client_budget_company'],
                // новые клиенты
                $department['deals_new_client_count'], $department['deals_new_client_exec_sum'], $department['deals_new_client_credit_sum'], $department['deals_new_client_budget_company'], // 17
                // продукты
                $department['deals_fz_44_615_count'], $department['deals_fz_44_615_budget_company'],
                $department['deals_fz_223_count'], $department['deals_fz_223_budget_company'],
                $department['deals_kbg_count'], $department['deals_kbg_budget_company'],
                $department['deals_credit_count'], $department['deals_credit_budget_company'],
                $department['deals_tz_count'], $department['deals_tz_budget_company'], // 27
                // источник
                $department['deals_agents_count'], $department['deals_agents_budget_company'],
                $department['deals_recommendations_count'], $department['deals_recommendations_budget_company'],
                $department['deals_cold_deal_count'], $department['deals_cold_deal_budget_company'],
                $department['deals_direct_count'], $department['deals_direct_budget_company'],
                $department['deals_entry_count'], $department['deals_entry_budget_company'],
                $department['deals_ts_count'], $department['deals_ts_budget_company'], // 39
                // диапазон продукта
                $department['deals_up_to_1_m_count'], $department['deals_up_to_1_m_budget_company'],
                $department['deals_up_to_10_m_count'], $department['deals_up_to_10_m_budget_company'],
                $department['deals_up_to_30_m_count'], $department['deals_up_to_30_m_budget_company'],
                $department['deals_up_to_50_m_count'], $department['deals_up_to_50_m_budget_company'],
                $department['deals_more_than_50_m_count'], $department['deals_more_than_50_m_budget_company'], // 49
            ];
            $this->addRow($row, $this->totalDepartmentStyle);

            foreach ($department['items'] as $manager) {
                $manager = (array)$manager;
                $row = [
                    $manager['title'] ?? 'Менеджер не указан',
                    // все заявки
                    $manager['deals_count'], $manager['deals_exec_sum'], $manager['deals_credit_sum'], $manager['deals_budget_company'],
                    // была оплата
                    $manager['deals_payment_performed_count'], $manager['deals_payment_performed_exec_sum'], $manager['deals_payment_performed_credit_sum'], $manager['deals_payment_performed_budget_company'],
                    // вернувшийся
                    $manager['deals_returned_client_count'], $manager['deals_returned_client_exec_sum'], $manager['deals_returned_client_credit_sum'], $manager['deals_returned_client_budget_company'],
                    // новые клиенты
                    $manager['deals_new_client_count'], $manager['deals_new_client_exec_sum'], $manager['deals_new_client_credit_sum'], $manager['deals_new_client_budget_company'], // 17
                    // продукты
                    $manager['deals_fz_44_615_count'], $manager['deals_fz_44_615_budget_company'],
                    $manager['deals_fz_223_count'], $manager['deals_fz_223_budget_company'],
                    $manager['deals_kbg_count'], $manager['deals_kbg_budget_company'],
                    $manager['deals_credit_count'], $manager['deals_credit_budget_company'],
                    $manager['deals_tz_count'], $manager['deals_tz_budget_company'], // 27
                    // источник
                    $manager['deals_agents_count'], $manager['deals_agents_budget_company'],
                    $manager['deals_recommendations_count'], $manager['deals_recommendations_budget_company'],
                    $manager['deals_cold_deal_count'], $manager['deals_cold_deal_budget_company'],
                    $manager['deals_direct_count'], $manager['deals_direct_budget_company'],
                    $manager['deals_entry_count'], $manager['deals_entry_budget_company'],
                    $manager['deals_ts_count'], $manager['deals_ts_budget_company'], // 39
                    // диапазон продукта
                    $manager['deals_up_to_1_m_count'], $manager['deals_up_to_1_m_budget_company'],
                    $manager['deals_up_to_10_m_count'], $manager['deals_up_to_10_m_budget_company'],
                    $manager['deals_up_to_30_m_count'], $manager['deals_up_to_30_m_budget_company'],
                    $manager['deals_up_to_50_m_count'], $manager['deals_up_to_50_m_budget_company'],
                    $manager['deals_more_than_50_m_count'], $manager['deals_more_than_50_m_budget_company'], // 49
                ];
                $this->addRow($row, $this->bodyStyle);
            }
        }
        $row = [
            'ВСЕГО ПО КОМПАНИИ',
            // все заявки
            $data['deals_count'], $data['deals_exec_sum'], $data['deals_credit_sum'], $data['deals_budget_company'],
            // была оплата
            $data['deals_payment_performed_count'], $data['deals_payment_performed_exec_sum'], $data['deals_payment_performed_credit_sum'], $data['deals_payment_performed_budget_company'],
            // вернувшийся
            $data['deals_returned_client_count'], $data['deals_returned_client_exec_sum'], $data['deals_returned_client_credit_sum'], $data['deals_returned_client_budget_company'],
            // новые клиенты
            $data['deals_new_client_count'], $data['deals_new_client_exec_sum'], $data['deals_new_client_credit_sum'], $data['deals_new_client_budget_company'], // 17
            // продукты
            $data['deals_fz_44_615_count'], $data['deals_fz_44_615_budget_company'],
            $data['deals_fz_223_count'], $data['deals_fz_223_budget_company'],
            $data['deals_kbg_count'], $data['deals_kbg_budget_company'],
            $data['deals_credit_count'], $data['deals_credit_budget_company'],
            $data['deals_tz_count'], $data['deals_tz_budget_company'], // 27
            // источник
            $data['deals_agents_count'], $data['deals_agents_budget_company'],
            $data['deals_recommendations_count'], $data['deals_recommendations_budget_company'],
            $data['deals_cold_deal_count'], $data['deals_cold_deal_budget_company'],
            $data['deals_direct_count'], $data['deals_direct_budget_company'],
            $data['deals_entry_count'], $data['deals_entry_budget_company'],
            $data['deals_ts_count'], $data['deals_ts_budget_company'], // 39
            // диапазон продукта
            $data['deals_up_to_1_m_count'], $data['deals_up_to_1_m_budget_company'],
            $data['deals_up_to_10_m_count'], $data['deals_up_to_10_m_budget_company'],
            $data['deals_up_to_30_m_count'], $data['deals_up_to_30_m_budget_company'],
            $data['deals_up_to_50_m_count'], $data['deals_up_to_50_m_budget_company'],
            $data['deals_more_than_50_m_count'], $data['deals_more_than_50_m_budget_company'], // 49
        ];
        $this->addRow($row, $this->totalStyle);

        $this->writer->close();
    }
}
