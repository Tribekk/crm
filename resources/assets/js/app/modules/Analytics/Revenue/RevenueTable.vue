<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <td>МОП</td>
        <td>Общее кол-во сделок</td>
        <td>Выручка на компанию, руб.</td>
        <td>Средняя выручка за 3 мес., руб.</td>
        <td>До вступления в банк, руб.</td>
        <td>% по сделкам</td>
        <td>Выручка на комп. за полугодие, руб.</td>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in items" class="interactive" :class="{'even': (i % 2 === 0)}">
        <td>{{ item.fio }}</td>
        <td>{{ item.month_count | numberFilter }}</td>
        <td>{{ item.month_income | priceFilter }}</td>
        <td>{{ item.avg_three_months_income | priceFilter }}</td>
        <td>{{ item.left_net_income | priceFilter }}</td>
        <td>{{ item.percent | numberFilter }}%</td>
        <td>{{ item.half_year_net_income | priceFilter }}</td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {dateFormat, numberFilter, priceFilter} from "@app/util/filters";
import {DealClientType, DealSourceChannel} from "@app/modules/CRM/Enum/EnumList";
import moment from "moment";
import {MonthsEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "RevenueTable",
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
}
</script>

<style scoped lang="scss">
@media print {
  @page {
    size: landscape
  }
}
</style>
