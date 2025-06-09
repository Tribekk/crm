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
          label="Куратор отдела аналитики"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="user_fio"
          label="Аналитик"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="count"
          label="Кол-во закрытых задач"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="estimate"
          label="Время плановое, итого"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="lead_time"
          label="Время фактическое, итого"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="deviation_in_minutes"
          label="Отклонение, ч."
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          class="bg-second-0"
          name="deviation_percent"
          label="Отклонение, %"
        />
      </tr>
      </thead>
      <tbody>
      <tr-interactive v-for="(item, i) in items" :trCustomClass="{'even': (i % 2 === 0)}">
        <td>{{ item.curator_fio }}</td>
        <td>{{ item.user_fio }}</td>
        <td>
          <a
            target="_blank"
            :href="link({curator: item.curator_id, responsible: item.user_id })"
            class="text-underline text-black"
          >
            {{ item.count | priceFilter }}
          </a>
        </td>
        <td>{{ item.estimate | stopwatchInMinutes }}</td>
        <td>{{ item.lead_time | stopwatchInMinutes }}</td>
        <td>
          <span v-tooltip="getDeviationTooltip(item)" :class="getDeviationStyle(item)">
            {{ item.deviation_in_minutes | stopwatchInMinutes }}
          </span>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(item)" :class="getDeviationStyle(item)">
            {{ item.deviation_percent }}%
          </span>
        </td>
      </tr-interactive>
      </tbody>
    </table>
  </div>
</template>

<script>
import {priceFilter, stopwatchInMinutes, timeDeviation} from "@/js/api/filters/filters";
import qs from "qs";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";
import TrInteractive from "@/js/analytics/components/Table/TrInteractive.vue";

export default {
  name: "PlanFactTable",
  components: {TrInteractive, ThSort},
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
    priceFilter,
    timeDeviation,
    stopwatchInMinutes,
    deviationFilter(v) {
      v = Math.abs(v);
      return priceFilter(v);
    }
  },
  methods: {
    stopwatchInMinutes,
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    },
    getDeviationStyle(item) {
      return item.deviation_percent <= 10
        ? 'text-success font-bold'
        : 'text-danger font-bold';
    },
    getDeviationTooltip(item) {
      return item.is_positive
        ? 'Выполнено быстрее на ' + timeDeviation(Math.abs(item.deviation))
        : 'Просрочено на ' + timeDeviation(Math.abs(item.deviation));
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
