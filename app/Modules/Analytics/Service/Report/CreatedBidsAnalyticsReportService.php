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
        10, 20, 20, 20,
        10, 20, 20, 20,
        10, 20, 20, 20, // 17
        10, 20, 10, 20, 10, 20, 10, 20, 10, 20, // 27
        10, 20, 10, 20, 10, 20, 10, 20, 10, 20, 10, 20, // 39
        10, 20, 10, 20, 10, 20, 10, 20, 10, 20, // 49
    ];

    protected array $headers = [
        [
            null,
            'Все заявки', null, null, null,
            'Была оплата', null, null, null,
            'Вернувшийся', null, null, null,
            'Новые клиенты', null, null, null,
            'Продукты', null, null, null, null, null, null, null, null, null,
            'Источник', null, null, null, null, null, null, null, null, null, null, null,
            'Диапазон продукта', null, null, null, null, null, null, null, null, null,
        ],
        [
            null,
            'Кол-во', 'Сумма БГ', 'Сумма кредита', 'Бюджет',
            'Кол-во', 'Сумма БГ', 'Сумма кредита', 'Бюджет',
            'Кол-во', 'Сумма БГ', 'Сумма кредита', 'Бюджет',
            'Кол-во', 'Сумма БГ', 'Сумма кредита', 'Бюджет',
            '44 ФЗ /615 ФЗ', null, '223 ФЗ', null, 'КБГ', null, 'Кредит', null, 'ТЗ', null,
            'Агенты', null, 'Рекомендация', null, 'Холодный обзвон', null, 'Прямой', null, 'Вход', null, 'ТС', null,
            'до 1 млн. руб', null, 'от 1 до 10 млн. руб', null, 'от 10 до 30 млн. руб', null, 'от 30 до 50 млн. руб', null, 'более 50 млн. руб', null,
        ],
        [
            null,
            null, null, null, null, null, null, null, null, null, null, null, null, null, null, null, null,
            'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет',
            'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет',
            'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет', 'Кол-во', 'Бюджет',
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
        $excelData = [];
        foreach ($data['items'] as $department) {
            $excelData[] = [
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
            foreach ($department['items'] as $manager) {
                $manager = (array)$manager;
                $excelData[] = [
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
            }
        }
        $excelData[] = [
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
        parent::download($excelData, $name);
    }
}
