<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th>РОП</th>
        <th>МОП</th>
        <th>Кол-во сделок</th>
        <th>Кол-во часов</th>
        <th>Кол-во сделок выданных</th>
        <th>Кол-во часов для выданных сделок</th>
        <th>Кол-во сделок не выданных</th>
        <th>Кол-во часов для не выданных сделок</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in items" class="interactive" :class="{'even': (i % 2 === 0)}">
        <td>{{ item.leader_fio }}</td>
        <td>{{ item.user_fio }}</td>
        <td>{{ item.deals_count | numberFilter }}</td>
        <td>
          <span v-tooltip="getDeviationTooltip(item.lead_time)">
            {{ item.lead_time_in_hours | priceFilter }}
          </span>
        </td>
        <td>{{ item.deals_paid_count | numberFilter }}</td>
        <td>
          <span v-tooltip="getDeviationTooltip(item.lead_time_paid)">
            {{ item.lead_time_paid_in_hours | priceFilter }}
          </span>
        </td>
        <td>{{ item.deals_work_count | numberFilter }}</td>
        <td>
          <span v-tooltip="getDeviationTooltip(item.lead_time_work)">
            {{ item.lead_time_work_in_hours | priceFilter }}
          </span>
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter, priceFilter, timeDeviation} from "@app/util/filters";

export default {
  name: "TaskEfficiencyTable",
  props: {
    items: {
      type: Array,
      required: true
    },
  },
  filters: {
    numberFilter,
    priceFilter
  },
  methods: {
    getDeviationTooltip(deviation) {
      return timeDeviation(Math.abs(deviation))
    },
  }
}
</script>

<style scoped lang="scss">
@media print {
  @page {
    size: landscape
  }
}
</style>
