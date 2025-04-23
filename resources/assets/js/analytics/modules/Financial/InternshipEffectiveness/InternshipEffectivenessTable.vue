<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th class="bg-second-0">ФИО</th>
        <th class="bg-second-0">Дата приема на работу</th>
        <th class="bg-second-0">Кол-во месяцев</th>
        <th class="bg-second-0">Общ. доход, руб.</th>
        <th class="bg-second-0">Средняя, руб.</th>
        <th v-for="period in periods" class="bg-second-0">
          {{ period.title }}
        </th>
        <th class="bg-second-0">Средняя 2 этап, руб.</th>
        <th class="bg-second-0">Средняя 3 этап, руб.</th>
        <th class="bg-second-0">Средняя 4 этап, руб.</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(manager, i) in managers" :class="{'even': (i % 2 === 0)}" class="interactive">
        <td>{{ manager.fio }}</td>
        <td>{{ manager.dateEmployment | dateFormat }}</td>
        <td>{{ manager.months | numberFilter }}</td>
        <td>{{ manager.netIncomeTotal | priceFilter }}</td>
        <td>{{ manager.netIncomeAvg | priceFilter }}</td>
        <td v-for="period in periods">
          <span v-if="manager.items[period.period].isWorked">
            {{ manager.items[period.period].netIncome | priceFilter }}
          </span>
          <span v-else>-</span>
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
import {dateFormat, numberFilter, priceFilter} from "@/js/api/filters/filters";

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
  methods: {},
}
</script>

<style lang="scss" scoped>
@media print {
  @page {
    size: landscape
  }
}
</style>
