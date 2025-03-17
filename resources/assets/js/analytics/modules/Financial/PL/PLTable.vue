<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th rowspan="2" class="bg-second-0">Период</th>
        <th rowspan="2" class="bg-second-0">Компания</th>
        <th rowspan="2" class="bg-second-0">ИНН</th>
        <th rowspan="2" class="bg-second-0">Продукт</th>
        <th rowspan="2" class="bg-second-0">Дата выдачи продукта</th>
        <th rowspan="2" class="bg-second-0">Банк/портал</th>
        <th rowspan="2" class="bg-second-0">ЛК выдачи</th>
        <th rowspan="2" class="bg-second-0">Сумма, руб.</th>
        <th rowspan="2" class="bg-second-0">Тариф на банк/портал, руб.</th>
        <th rowspan="2" class="bg-second-0">Сумма комиссионного вознаграждения, руб.</th>
        <th rowspan="2" class="bg-second-0">Источник поступления заявки</th>
        <th rowspan="2" class="bg-second-0">Первичная/повторная сделка</th>
        <th :colspan="maxAgentsCount * 3" class="bg-second-0">Агенты</th>
        <th rowspan="2" class="bg-second-0">Доход ФКЦ, руб.</th>
        <th rowspan="2" class="bg-second-0">ФИО Менеджера</th>
        <th rowspan="2" class="bg-second-0">ЗП Менеджера, руб.</th>
        <th rowspan="2" class="bg-second-0">ФИО Руководителя</th>
        <th rowspan="2" class="bg-second-0">ЗП РОП, руб.</th>
        <th rowspan="2" class="bg-second-0">Доходы компании, руб.</th>
        <th rowspan="2" class="bg-second-0">Сделка</th>
      </tr>
      <tr class="bg-second-0">
        <template v-for="i in maxAgentsCount">
          <th class="bg-second-0 row-2">ФИО агента/клиента</th>
          <th class="bg-second-0 row-2">Комиссионное вознаграждение, руб.</th>
          <th class="bg-second-0 row-2">Статус оплаты, руб.</th>
        </template>
      </tr>
      </thead>
      <tbody>
      <tr
        v-for="(item, i) in items"
        :class="{'even': (i % 2 === 0)}"
        class="interactive"
      >
        <td>{{ item.period | periodFilter }}</td>
        <td>{{ item.full_name }}</td>
        <td>{{ item.inn }}</td>
        <td>{{ item.product_type }}</td>
        <td>{{ item.paid_for | dateTimeFilter }}</td>
        <td>{{ item.issued_type }}</td>
        <td>{{ item.profile_type }}</td>
        <td>{{ item.sum | priceFilter }}</td>
        <td>{{ item.rate | priceFilter }}</td>
        <td>{{ item.commission | priceFilter }}</td>
        <td>{{ item.source_type }}</td>
        <td>{{ item.client_type }}</td>
        <template v-for="i in maxAgentsCount">
          <td>{{ item.agents[i - 1]?.agent_fio ?? '' }}</td>
          <td>{{ (item.agents[i - 1]?.agent_commission ?? '') | priceFilter }}</td>
          <td>{{ item.agents[i - 1]?.payment_status ?? '' }}</td>
        </template>
        <td>{{ item.income | priceFilter }}</td>
        <td>{{ item.manager_fio }}</td>
        <td>{{ item.income_manager | priceFilter }}</td>
        <td>{{ item.leader_fio }}</td>
        <td>{{ item.income_leader | priceFilter }}</td>
        <td>{{ item.company_income | priceFilter }}</td>
        <td>
          <a target="_blank" :href="`/app/crm-deals/${item.deal_id}`" class="text-underline text-black">
            {{ item.deal_title }}
          </a>
        </td>
      </tr>
      <tr class="interactive total-1" >
        <td colspan="7">ИТОГО</td>
        <td>{{ total.sum | priceFilter }}</td>
        <td>{{ total.rate | priceFilter }}</td>
        <td>{{ total.commission | priceFilter }}</td>
        <td :colspan="2 + (maxAgentsCount * 3)"></td>
        <td>{{ total.income | priceFilter }}</td>
        <td></td>
        <td>{{ total.income_manager | priceFilter }}</td>
        <td></td>
        <td>{{ total.income_leader | priceFilter }}</td>
        <td>{{ total.company_income | priceFilter }}</td>
        <td></td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {dateFormat, dateTimeFilter, numberFilter, priceFilter} from "@/js/api/filters/filters";
import {DealClientType, DealSourceChannel} from "@app/modules/CRM/Enum/EnumList";
import moment from "moment";
import {MonthsEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "PLTable",
  computed: {
    DealClientType() {
      return DealClientType
    },
    DealSourceChannel() {
      return DealSourceChannel
    },
    maxAgentsCount() {
      return Math.max(...this.items.map(item => item.agents_count));
    },
    items() {
      return this.data.items ?? [];
    },
    total() {
      return this.data.total ?? {};
    },
  },
  props: {
    data: {
      type: Object,
      required: true
    },
    from: {
      type: String,
      required: true
    },
    to: {
      type: String,
      required: true
    },
  },
  filters: {
    priceFilter,
    numberFilter,
    dateFormat,
    dateTimeFilter,
    periodFilter(period) {
      const months = Object.values(MonthsEnum).map(m => m.title);
      return months[moment(period).format('M') - 1] + ', ' + moment(period).format('Y');
    },
  },
}
</script>

<style lang="scss" scoped>
.table-analytics  {
  .table {
    th {
      &.row-2 {
        top: 32px;
        border: 1px solid;
      }
    }
  }
}
@media print {
  @page {
    size: landscape
  }
}
</style>
