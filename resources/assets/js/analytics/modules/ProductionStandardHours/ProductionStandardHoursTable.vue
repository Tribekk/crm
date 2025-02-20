<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th>Куратор</th>
        <th>Аналитик</th>
        <th>Норма часов</th>
        <th>Отработанное время</th>
        <th>Отклонение, ч</th>
        <th>Отклонение, %</th>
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
