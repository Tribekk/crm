<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th class="bg-second-0">Куратор</th>
        <th class="bg-second-0">Аналитик</th>
        <th class="bg-second-0">Количество закрытых задач</th>
        <th class="bg-second-0">Количество задач с ошибками</th>
        <th class="bg-second-0">% без ошибок</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in items" :class="{'even': (i % 2 === 0)}" class="interactive">
        <td>{{ item.curator_fio }}</td>
        <td>{{ item.fio }}</td>
        <td>
          <a target="_blank" :href="link({responsible: item.id, task_statuses: 'FINISHED' })" class="text-underline text-black">
            {{ item.count | numberFilter }}
          </a>
        </td>
        <td>
          <a target="_blank" :href="link({responsible: item.id, task_statuses: 'FINISHED', hasError: true })" class="text-underline text-black">
            {{ item.with_errors_count | numberFilter }}
          </a>
        </td>
        <td :class="getPercentStyle(item)">
          <span v-if="item.count !== 0">
            {{ item.percent | numberFilter }}%
          </span>
          <span v-else>-</span>
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter} from "@/js/api/filters/filters";
import qs from "qs";

export default {
  name: "ErrorReportTable",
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
    getPercentStyle(item) {
      return item.percent >= 90
        ? 'text-success font-bold'
        : 'text-danger font-bold';
    },
    link(query = {}) {
      return '/app/tasks?' + qs.stringify({
        ...query,
        finishDate: `${this.from};${this.to}`,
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
