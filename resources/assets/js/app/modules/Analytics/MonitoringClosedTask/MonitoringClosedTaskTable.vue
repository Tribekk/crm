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
      <tr v-for="(item, i) in items" :class="{'even': (i % 2 === 0)}" class="interactive">
        <td>{{ item.curator_fio }}</td>
        <td>
          <router-link :to="getRouteLink({curator: item.curator_id})" class="text-underline text-black">
            {{ item.closed_tasks_count | numberFilter }}
          </router-link>
        </td>
        <td>
          <router-link :to="getRouteLink({curator: item.curator_id, closed24: true})" class="text-underline text-black">
            {{ item.closed_tasks_24_count | numberFilter }}
          </router-link>
        </td>
        <td>{{ item.closed_tasks_percent | numberFilter }}</td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter} from "@app/util/filters";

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
    getRouteLink(query = {}) {
      return {
        name: 'tasks',
        query: {
          ...query,
          createdAt: `${this.from};${this.to}`,
        }
      };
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
