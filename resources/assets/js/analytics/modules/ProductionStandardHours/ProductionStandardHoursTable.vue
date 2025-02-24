<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th class="bg-second-0">Куратор</th>
        <th class="bg-second-0">Аналитик</th>
        <th class="bg-second-0">Норма часов</th>
        <th class="bg-second-0">Отработанное время</th>
        <th class="bg-second-0">Отклонение, ч</th>
        <th class="bg-second-0">Отклонение, %</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in items" :class="{'even': (i % 2 === 0)}" class="interactive">
        <td>{{ item.curator_fio }}</td>
        <td>{{ item.user_fio }}</td>
        <td>{{ item.rate_time_in_hours | priceFilter }}</td>
        <td>{{ item.lead_time_in_hours | priceFilter }}</td>
        <td>
          <span v-tooltip="getDeviationTooltip(item)" :class="getDeviationStyle(item)">
          {{ item.deviation_in_hours | deviationFilter }}
          </span>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(item)" :class="getDeviationStyle(item)">
            {{ item.deviation_in_percent | deviationFilter }}%
          </span>
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter, priceFilter, timeDeviation} from "@/js/api/filters/filters";

export default {
  name: "ProductionStandardHoursTable",
  props: {
    items: {
      type: Array,
      required: true
    },
  },
  filters: {
    numberFilter,
    priceFilter,
    deviationFilter(v) {
      v = Math.abs(v);
      return priceFilter(v);
    }
  },
  methods: {
    getDeviationStyle(item) {
      return item.deviation < 0
        ? 'text-success font-bold'
        : 'text-danger font-bold';
    },
    getDeviationTooltip(item) {
      return item.deviation < 0
        ? 'Превышено на ' + timeDeviation(Math.abs(item.deviation))
        : 'Меньше на ' + timeDeviation(Math.abs(item.deviation));
    },
  },
}
</script>

<style lang="scss" scoped>
@media print {
  @page {
    size: landscape
  }
}
</style>
