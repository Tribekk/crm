<template>
  <div>
    <div id="tableAnalytics" class="table-analytics mt-4">
      <table class="table">
        <thead class="break-spaces">
        <tr class="bg-second-0">
          <th class="bg-second-0">МОП</th>
          <th class="bg-second-0">Общее кол-во сделок</th>
          <th class="bg-second-0">Выручка на компанию, руб.</th>
          <th class="bg-second-0">Средняя выручка за 3 мес., руб.</th>
          <th class="bg-second-0">До вступления в банк, руб.</th>
          <th class="bg-second-0">% по сделкам</th>
          <th class="bg-second-0">Выручка на комп. за полугодие, руб.</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(item, i) in items" :class="{'even': (i % 2 === 0)}" class="interactive">
          <td>{{ item.fio }}</td>
          <td>
            <a
              target="_blank"
              :href="link({managers: item.id, states: 'PAID'})"
              class="text-underline text-black"
            >
              {{ item.month_count | numberFilter }}
            </a>
          </td>
          <td>{{ item.month_income | priceFilter }}</td>
          <td :class="{
            'text-danger': item.avg_three_months_income >= 680000 && item.avg_three_months_income < 700000,
            'font-bold': item.avg_three_months_income >= 680000 && item.avg_three_months_income < 700000,
          }">
            {{ item.avg_three_months_income | priceFilter }}
          </td>
          <td>
            <span v-if="item.left_net_income <= 0" class="text-primary font-bold">в банке</span>
            <span v-else>{{ item.left_net_income | priceFilter }}</span>
          </td>
          <td>{{ item.percent | priceFilter }}%</td>
          <td>{{ item.half_year_net_income | priceFilter }}</td>
        </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import {dateFormat, numberFilter, priceFilter} from "@/js/api/filters/filters";
import {DealClientType, DealSourceChannel} from "@app/modules/CRM/Enum/EnumList";
import moment from "moment";
import {MonthsEnum} from "@/js/api/Enums/EnumList";
import qs from "qs";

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
  methods: {
    link(query = {}) {
      return '/app/crm-deals?' + qs.stringify({
        ...query,
        paid_for: `${this.from};${this.to}`,
        is_budget_paid_for: true,
      });
    },
  }
}
</script>

<style lang="scss" scoped>
@media print {
  @page {
    size: landscape
  }
}
</style>
