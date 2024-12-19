<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <td rowspan="2">Период</td>
        <td rowspan="2">Компания</td>
        <td rowspan="2">ИНН</td>
        <td rowspan="2">Продукт</td>
        <td rowspan="2">Дата выдачи продукта</td>
        <td rowspan="2">Банк/портал</td>
        <td rowspan="2">ЛК выдачи</td>
        <td rowspan="2">Сумма, руб.</td>
        <td rowspan="2">Тариф на банк/портал, руб.</td>
        <td rowspan="2">Сумма комиссионного вознаграждения, руб.</td>
        <td rowspan="2">Источник поступления заявки</td>
        <td rowspan="2">Первичная/повторная сделка</td>
        <td :colspan="maxAgentsCount * 3">Агенты</td>
        <td rowspan="2">Доход ФКЦ, руб.</td>
        <td rowspan="2">ФИО Менеджера</td>
        <td rowspan="2">ЗП Менеджера, руб.</td>
        <td rowspan="2">ФИО Руководителя</td>
        <td rowspan="2">ЗП РОП, руб.</td>
        <td rowspan="2">Доходы компании, руб.</td>
      </tr>
      <tr class="bg-second-0">
        <template v-for="i in maxAgentsCount">
          <td>ФИО агента/клиента</td>
          <td>Комиссионное вознаграждение, руб.</td>
          <td>Статус оплаты, руб.</td>
        </template>
      </tr>
      </thead>
      <tbody>
      <tr
        v-for="(item, i) in items"
        class="interactive"
        :class="{'even': (i % 2 === 0)}"
      >
        <td>{{ item.period | periodFilter }}</td>
        <td>{{ item.full_name }}</td>
        <td>{{ item.inn }}</td>
        <td>{{ item.product_type }}</td>
        <td>{{ item.paid_for | dateFormat }}</td>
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
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter, priceFilter, dateFormat} from "@app/util/filters";
import {DealClientType, DealSourceChannel, DealSourceType} from "@app/modules/CRM/Enum/EnumList";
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
  },
  props: {
    items: {
      type: Array,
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
    periodFilter(period) {
      const months = Object.values(MonthsEnum).map(m => m.title);
      return months[moment(period).format('M') - 1] + ', ' + moment(period).format('Y');
    },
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
    getRouteLink(query = {}) {
      return {
        name: 'crm-deals',
        query: { ...query,
          from: this.from,
          to: this.to,
          source_types: 'ENTRY'
        }
      };
    },
  },
}
</script>

<style scoped lang="scss">
@media print{@page {size: landscape}}
</style>
