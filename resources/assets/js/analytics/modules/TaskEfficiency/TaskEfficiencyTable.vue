<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th class="bg-second-0">РОП</th>
        <th class="bg-second-0">МОП</th>
        <th class="bg-second-0">Кол-во сделок</th>
        <th class="bg-second-0">Кол-во часов</th>
        <th class="bg-second-0">Кол-во сделок выданных</th>
        <th class="bg-second-0">Кол-во часов для выданных сделок</th>
        <th class="bg-second-0">Кол-во сделок не выданных</th>
        <th class="bg-second-0">Кол-во часов для не выданных сделок</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in items" :class="{'even': (i % 2 === 0)}" class="interactive">
        <td>{{ item.leader_fio }}</td>
        <td>{{ item.user_fio }}</td>
        <td>
          <a
            target="_blank"
            :href="link({task_author: item.user_id})"
            class="text-underline text-black"
          >
            {{ item.deals_count | numberFilter }}
          </a>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(item.lead_time)">
            {{ item.lead_time_in_hours | priceFilter }}
          </span>
        </td>
        <td>
          <a
            target="_blank"
            :href="link({task_author: item.user_id, states: 'PAID'})"
            class="text-underline text-black"
          >
            {{ item.deals_paid_count | numberFilter }}
          </a>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(item.lead_time_paid)">
            {{ item.lead_time_paid_in_hours | priceFilter }}
          </span>
        </td>
        <td>
          <a
            target="_blank"
            :href="link({task_author: item.user_id, states_not: 'PAID'})"
            class="text-underline text-black"
          >
            {{ item.deals_work_count | numberFilter }}
          </a>
        </td>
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
import {numberFilter, priceFilter, timeDeviation} from "@/js/api/filters/filters";
import qs from "qs";

export default {
  name: "TaskEfficiencyTable",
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
    numberFilter,
    priceFilter
  },
  methods: {
    getDeviationTooltip(deviation) {
      return timeDeviation(Math.abs(deviation))
    },
    link(query = {}) {
      return '/app/crm-deals?' + qs.stringify({
        ...query,
        from: null,
        to: null,
        task_closed_at: `${this.from};${this.to}`,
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
