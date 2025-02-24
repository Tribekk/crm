<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th class="bg-second-0">ФИО куратора</th>
        <th class="bg-second-0">Кол-во закрытых задач</th>
        <th class="bg-second-0">Кол-во закрытых задач за 24 часа</th>
        <th class="bg-second-0">Доля закрытых за 24 часа задач, %</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in items" :class="{'even': (i % 2 === 0)}" class="interactive">
        <td>{{ item.curator_fio }}</td>
        <td>
          <a target="_blank" :href="link({curator: item.curator_id})" class="text-underline text-black">
            {{ item.closed_tasks_count | numberFilter }}
          </a>
        </td>
        <td>
          <a target="_blank" :href="link({curator: item.curator_id, closed24: true})" class="text-underline text-black">
            {{ item.closed_tasks_24_count | numberFilter }}
          </a>
        </td>
        <td>{{ item.closed_tasks_percent | numberFilter }}</td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter} from "@/js/api/filters/filters";
import qs from "qs";

export default {
  name: "MonitoringClosedTaskTable",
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
  },
  methods: {
    link(query = {}) {
      return '/app/tasks?' + qs.stringify({
        ...query,
        createdAt: `${this.from};${this.to}`,
      });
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
