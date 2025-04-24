<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="curator_fio"
          label="ФИО куратора"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="closed_tasks_count"
          label="Кол-во закрытых задач"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="closed_tasks_24_count"
          label="Кол-во закрытых задач за 24 часа"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="closed_tasks_percent"
          label="Доля закрытых за 24 часа задач, %"
        />
      </tr>
      </thead>
      <tbody>
      <tr-interactive v-for="(item, i) in items" :trCustomClass="{'even': (i % 2 === 0)}">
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
      </tr-interactive>
      </tbody>
    </table>
  </div>
</template>

<script>
import {numberFilter} from "@/js/api/filters/filters";
import qs from "qs";
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";

export default {
  name: "MonitoringClosedTaskTable",
  components: {ThSort, TrInteractive},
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
    sort: {
      type: Object,
      required: true
    },
  },
  filters: {
    numberFilter,
  },
  methods: {
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    },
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
