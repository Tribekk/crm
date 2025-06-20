<template>
  <div>
    <div id="tableAnalytics" class="table-analytics mt-4">
      <table class="table">
        <thead class="break-spaces">
        <tr class="bg-second-0">
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="fio"
            label="МОП"
          />
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="month_count"
            label="Общее кол-во сделок"
          />
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="month_income"
            label="Выручка на компанию, руб."
          />
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="avg_three_months_income"
            label="Средняя выручка за 3 мес., руб."
          />
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="left_income"
            label="До вступления в банк, руб."
          />
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="percent"
            label="% по сделкам"
          />
          <th-sort
            :sort="sort"
            @sort="onSort"
            class="bg-second-0"
            name="half_year_income"
            label="Выручка на комп. за полугодие, руб."
          />
          <th>Доход на 1 января 2025</th>
        </tr>
        </thead>
        <tbody>
        <tr-interactive v-for="(item, i) in items" :trCustomClass="{'even': (i % 2 === 0)}">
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
            'text-danger': item.left_income <= 0 && item.avg_three_months_income < 700000,
            'font-bold': item.left_income <= 0 && item.avg_three_months_income < 700000,
          }">
            {{ item.avg_three_months_income | priceFilter }}
          </td>
          <td>
            <span v-if="item.left_income <= 0" class="text-primary font-bold">в банке</span>
            <span v-else>{{ item.left_income | priceFilter }}</span>
          </td>
          <td>{{ item.percent | priceFilter }}%</td>
          <td>{{ item.half_year_income | priceFilter }}</td>
          <td>{{ item.balance | priceFilter }}</td>
        </tr-interactive>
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
import ThSort from "@/js/analytics/components/Table/ThSort.vue";
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";

export default {
  name: "RevenueTable",
  components: {TrInteractive, ThSort},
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
    sort: {
      type: Object,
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
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    },
    link(query = {}) {
      return '/app/crm-deals?' + qs.stringify({
        ...query,
        paidFor: `${this.from};${this.to}`,
        isBudgetPaidFor: true,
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
