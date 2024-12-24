<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <td>ФИО</td>
        <td>Дата приема на работу</td>
        <td>Кол-во месяцев</td>
        <td>Общ. доход, руб.</td>
        <td>Средняя, руб.</td>
        <td v-for="period in periods">
          {{ period.title }}
        </td>
        <td>Средняя 2 этап, руб.</td>
        <td>Средняя 3 этап, руб.</td>
        <td>Средняя 4 этап, руб.</td>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(manager, i) in managers" class="interactive" :class="{'even': (i % 2 === 0)}">
        <td>{{ manager.fio }}</td>
        <td>{{ manager.dateEmployment | dateFormat }}</td>
        <td>{{ manager.months | numberFilter }}</td>
        <td>{{ manager.netIncomeTotal | priceFilter }}</td>
        <td>{{ manager.netIncomeAvg | priceFilter }}</td>
        <td v-for="period in periods">
          {{ manager.items[period.period].isWorked ? (manager.items[period.period].netIncome | priceFilter) : '-' }}
        </td>
        <td>{{ manager.stage2 | priceFilter }}</td>
        <td>{{ manager.stage3 | priceFilter }}</td>
        <td>{{ manager.stage4 | priceFilter }}</td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {priceFilter, numberFilter, dateFormat} from "@app/util/filters";

export default {
  name: "InternshipEffectivenessTable",
  props: {
    managers: {
      type: Array,
      required: true
    },
    periods: {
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
  },
  data() {
    return {
      show: [],
    };
  },
  methods: {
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
