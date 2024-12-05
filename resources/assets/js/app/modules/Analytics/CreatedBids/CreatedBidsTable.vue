<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead>
      <tr>
        <td rowspan="3"></td>
        <td colspan="4">Все заявки</td>
        <td colspan="4">Была оплата</td>
        <td colspan="4">Вернувшийся</td>
        <td colspan="4">Новые клиенты</td>
        <td colspan="10">Продукты</td>
        <td colspan="12">Источник</td>
        <td colspan="10">Диапазон продукта</td>
      </tr>
      <tr>
        <td rowspan="2">Кол-во</td>
        <td rowspan="2">Сумма БГ</td>
        <td rowspan="2">Сумма кредита</td>
        <td rowspan="2">Бюджет</td>
        <td rowspan="2">Кол-во</td>
        <td rowspan="2">Сумма БГ</td>
        <td rowspan="2">Сумма кредита</td>
        <td rowspan="2">Бюджет</td>
        <td rowspan="2">Кол-во</td>
        <td rowspan="2">Сумма БГ</td>
        <td rowspan="2">Сумма кредита</td>
        <td rowspan="2">Бюджет</td>
        <td rowspan="2">Кол-во</td>
        <td rowspan="2">Сумма БГ</td>
        <td rowspan="2">Сумма кредита</td>
        <td rowspan="2">Бюджет</td>
        <td colspan="2">44 ФЗ /615 ФЗ</td>
        <td colspan="2">223 ФЗ</td>
        <td colspan="2">КБГ</td>
        <td colspan="2">Кредит</td>
        <td colspan="2">ТЗ</td>
        <td colspan="2">Агенты</td>
        <td colspan="2">Рекомендация</td>
        <td colspan="2">Холодный обзвон</td>
        <td colspan="2">Прямой</td>
        <td colspan="2">Вход</td>
        <td colspan="2">ТС</td>
        <td colspan="2">до 1 млн. руб</td>
        <td colspan="2">от 1 до 10 млн. руб</td>
        <td colspan="2">от 10 до 30 млн. руб</td>
        <td colspan="2">от 30 до 50 млн. руб</td>
        <td colspan="2">более 50 млн. руб</td>
      </tr>
      <tr>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
        <td>Кол-во</td>
        <td>Бюджет</td>
      </tr>
      </thead>
      <tbody>
      <tr>
        <td>ВСЕГО ПО КОМПАНИИ:</td>
        <td>{{ data.deals_count | priceFilter }}</td>
        <td>{{ data.deals_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_budget_company | priceFilter }}</td>
        <td>{{ data.deals_payment_performed_count | priceFilter }}</td>
        <td>{{ data.deals_payment_performed_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_payment_performed_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_payment_performed_budget_company | priceFilter }}</td>
        <td>{{ data.deals_returned_client_count | priceFilter }}</td>
        <td>{{ data.deals_returned_client_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_returned_client_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_returned_client_budget_company | priceFilter }}</td>
        <td>{{ data.deals_new_client_count | priceFilter }}</td>
        <td>{{ data.deals_new_client_exec_sum | priceFilter }}</td>
        <td>{{ data.deals_new_client_credit_sum | priceFilter }}</td>
        <td>{{ data.deals_new_client_budget_company | priceFilter }}</td>
        <td>{{ data.deals_fz_44_615_count | priceFilter }}</td>
        <td>{{ data.deals_fz_44_615_budget_company | priceFilter }}</td>
        <td>{{ data.deals_fz_223_count | priceFilter }}</td>
        <td>{{ data.deals_fz_223_budget_company | priceFilter }}</td>
        <td>{{ data.deals_kbg_count | priceFilter }}</td>
        <td>{{ data.deals_kbg_budget_company | priceFilter }}</td>
        <td>{{ data.deals_credit_count | priceFilter }}</td>
        <td>{{ data.deals_credit_budget_company | priceFilter }}</td>
        <td>{{ data.deals_tz_count | priceFilter }}</td>
        <td>{{ data.deals_tz_budget_company | priceFilter }}</td>
        <td>{{ data.deals_agents_count | priceFilter }}</td>
        <td>{{ data.deals_agents_budget_company | priceFilter }}</td>
        <td>{{ data.deals_recommendations_count | priceFilter }}</td>
        <td>{{ data.deals_recommendations_budget_company | priceFilter }}</td>
        <td>{{ data.deals_cold_deal_count | priceFilter }}</td>
        <td>{{ data.deals_cold_deal_budget_company | priceFilter }}</td>
        <td>{{ data.deals_direct_count | priceFilter }}</td>
        <td>{{ data.deals_direct_budget_company | priceFilter }}</td>
        <td>{{ data.deals_entry_count | priceFilter }}</td>
        <td>{{ data.deals_entry_budget_company | priceFilter }}</td>
        <td>{{ data.deals_ts_count | priceFilter }}</td>
        <td>{{ data.deals_ts_budget_company | priceFilter }}</td>
        <td>{{ data.deals_up_to_1_m_count | priceFilter }}</td>
        <td>{{ data.deals_up_to_1_m_budget_company | priceFilter }}</td>
        <td>{{ data.deals_up_to_10_m_count | priceFilter }}</td>
        <td>{{ data.deals_up_to_10_m_budget_company | priceFilter }}</td>
        <td>{{ data.deals_up_to_30_m_count | priceFilter }}</td>
        <td>{{ data.deals_up_to_30_m_budget_company | priceFilter }}</td>
        <td>{{ data.deals_up_to_50_m_count | priceFilter }}</td>
        <td>{{ data.deals_up_to_50_m_budget_company | priceFilter }}</td>
        <td>{{ data.deals_more_than_50_m_count | priceFilter }}</td>
        <td>{{ data.deals_more_than_50_m_budget_company | priceFilter }}</td>
      </tr>
      <template v-for="(department, i) in data.items">
        <tr :key="i">
          <td class="flex items-center gap-2">
            <i class="pi pi-minus-circle cursor-pointer" v-if="isShow(department)" @click="hideDepartment(department)"/>
            <i class="pi pi-plus-circle cursor-pointer" v-else @click="showDepartment(department)"/>
            {{ department.title ?? 'Не указан' }}
          </td>
          <td>{{ department.deals_count | priceFilter }}</td>
          <td>{{ department.deals_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_budget_company | priceFilter }}</td>
          <td>{{ department.deals_payment_performed_count | priceFilter }}</td>
          <td>{{ department.deals_payment_performed_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_payment_performed_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_payment_performed_budget_company | priceFilter }}</td>
          <td>{{ department.deals_returned_client_count | priceFilter }}</td>
          <td>{{ department.deals_returned_client_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_returned_client_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_returned_client_budget_company | priceFilter }}</td>
          <td>{{ department.deals_new_client_count | priceFilter }}</td>
          <td>{{ department.deals_new_client_exec_sum | priceFilter }}</td>
          <td>{{ department.deals_new_client_credit_sum | priceFilter }}</td>
          <td>{{ department.deals_new_client_budget_company | priceFilter }}</td>
          <td>{{ department.deals_fz_44_615_count | priceFilter }}</td>
          <td>{{ department.deals_fz_44_615_budget_company | priceFilter }}</td>
          <td>{{ department.deals_fz_223_count | priceFilter }}</td>
          <td>{{ department.deals_fz_223_budget_company | priceFilter }}</td>
          <td>{{ department.deals_kbg_count | priceFilter }}</td>
          <td>{{ department.deals_kbg_budget_company | priceFilter }}</td>
          <td>{{ department.deals_credit_count | priceFilter }}</td>
          <td>{{ department.deals_credit_budget_company | priceFilter }}</td>
          <td>{{ department.deals_tz_count | priceFilter }}</td>
          <td>{{ department.deals_tz_budget_company | priceFilter }}</td>
          <td>{{ department.deals_agents_count | priceFilter }}</td>
          <td>{{ department.deals_agents_budget_company | priceFilter }}</td>
          <td>{{ department.deals_recommendations_count | priceFilter }}</td>
          <td>{{ department.deals_recommendations_budget_company | priceFilter }}</td>
          <td>{{ department.deals_cold_deal_count | priceFilter }}</td>
          <td>{{ department.deals_cold_deal_budget_company | priceFilter }}</td>
          <td>{{ department.deals_direct_count | priceFilter }}</td>
          <td>{{ department.deals_direct_budget_company | priceFilter }}</td>
          <td>{{ department.deals_entry_count | priceFilter }}</td>
          <td>{{ department.deals_entry_budget_company | priceFilter }}</td>
          <td>{{ department.deals_ts_count | priceFilter }}</td>
          <td>{{ department.deals_ts_budget_company | priceFilter }}</td>
          <td>{{ department.deals_up_to_1_m_count | priceFilter }}</td>
          <td>{{ department.deals_up_to_1_m_budget_company | priceFilter }}</td>
          <td>{{ department.deals_up_to_10_m_count | priceFilter }}</td>
          <td>{{ department.deals_up_to_10_m_budget_company | priceFilter }}</td>
          <td>{{ department.deals_up_to_30_m_count | priceFilter }}</td>
          <td>{{ department.deals_up_to_30_m_budget_company | priceFilter }}</td>
          <td>{{ department.deals_up_to_50_m_count | priceFilter }}</td>
          <td>{{ department.deals_up_to_50_m_budget_company | priceFilter }}</td>
          <td>{{ department.deals_more_than_50_m_count | priceFilter }}</td>
          <td>{{ department.deals_more_than_50_m_budget_company | priceFilter }}</td>
        </tr>
        <tr v-for="(manager, j) in department.items" v-show="isShow(department)">
          <td>{{ manager.title ?? 'Не указан' }}</td>
          <td>{{ manager.deals_count | priceFilter }}</td>
          <td>{{ manager.deals_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_payment_performed_count | priceFilter }}</td>
          <td>{{ manager.deals_payment_performed_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_payment_performed_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_payment_performed_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_returned_client_count | priceFilter }}</td>
          <td>{{ manager.deals_returned_client_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_returned_client_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_returned_client_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_new_client_count | priceFilter }}</td>
          <td>{{ manager.deals_new_client_exec_sum | priceFilter }}</td>
          <td>{{ manager.deals_new_client_credit_sum | priceFilter }}</td>
          <td>{{ manager.deals_new_client_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_fz_44_615_count | priceFilter }}</td>
          <td>{{ manager.deals_fz_44_615_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_fz_223_count | priceFilter }}</td>
          <td>{{ manager.deals_fz_223_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_kbg_count | priceFilter }}</td>
          <td>{{ manager.deals_kbg_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_credit_count | priceFilter }}</td>
          <td>{{ manager.deals_credit_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_tz_count | priceFilter }}</td>
          <td>{{ manager.deals_tz_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_agents_count | priceFilter }}</td>
          <td>{{ manager.deals_agents_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_recommendations_count | priceFilter }}</td>
          <td>{{ manager.deals_recommendations_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_cold_deal_count | priceFilter }}</td>
          <td>{{ manager.deals_cold_deal_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_direct_count | priceFilter }}</td>
          <td>{{ manager.deals_direct_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_entry_count | priceFilter }}</td>
          <td>{{ manager.deals_entry_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_ts_count | priceFilter }}</td>
          <td>{{ manager.deals_ts_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_up_to_1_m_count | priceFilter }}</td>
          <td>{{ manager.deals_up_to_1_m_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_up_to_10_m_count | priceFilter }}</td>
          <td>{{ manager.deals_up_to_10_m_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_up_to_30_m_count | priceFilter }}</td>
          <td>{{ manager.deals_up_to_30_m_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_up_to_50_m_count | priceFilter }}</td>
          <td>{{ manager.deals_up_to_50_m_budget_company | priceFilter }}</td>
          <td>{{ manager.deals_more_than_50_m_count | priceFilter }}</td>
          <td>{{ manager.deals_more_than_50_m_budget_company | priceFilter }}</td>
        </tr>
      </template>
      </tbody>
    </table>
  </div>
</template>

<script>
import {priceFilter} from "@app/util/filters";

export default {
  name: "CreatedBidsTable",
  props: {
    data: {
      type: Object,
      required: true
    }
  },
  filters: {
    priceFilter,
  },
  data() {
    return {
      show: [],
    };
  },
  methods: {
    isShow(department) {
      return this.show.includes(department.title);
    },
    showDepartment(department) {
      if (this.isShow(department)) {
        return;
      }
      this.show.push(department.title);
    },
    hideDepartment(department) {
      if (!this.isShow(department)) {
        return;
      }
      const i = this.show.indexOf(department.title);
      this.show.splice(i, 1);
    },
  },
}
</script>
