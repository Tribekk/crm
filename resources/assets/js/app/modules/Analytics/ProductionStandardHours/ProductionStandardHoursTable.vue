<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th>ФИО куратора</th>
        <th>Кол-во закрытых задач</th>
        <th>Кол-во закрытых задач за 24 часа</th>
        <th>Доля закрытых за 24 часа задач, %</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in items" class="interactive" :class="{'even': (i % 2 === 0)}">
        <td>{{ item.curators_fio }}</td>
        <td>{{ item.closed_tasks_count | numberFilter }}</td>
        <td>{{ item.closed_tasks_24_count | numberFilter }}</td>
        <td>{{ item.closed_tasks_percent | numberFilter }}</td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter} from "@app/util/filters";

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
