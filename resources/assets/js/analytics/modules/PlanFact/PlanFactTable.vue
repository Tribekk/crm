<template>
  <div class="table-analytics-container  mt-4">
    <table class="table table-analytics">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th>Куратор отдела аналитики</th>
        <th>Аналитик</th>
        <th>Кол-во закрытых задач</th>
        <th>Время плановое, итого</th>
        <th>Время фактическое, итого</th>
        <th>Отклонение, ч.</th>
        <th>Отклонение, %</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="(item, i) in items" :class="{'even': (i % 2 === 0)}" class="interactive">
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
        <td>{{ item.estimate | stopwatch }}</td>
        <td>{{ item.lead_time | stopwatch }}</td>
        <td>
          <span v-tooltip="getDeviationTooltip(item)" :class="getDeviationStyle(item)">
            {{ item.deviation_in_hours | deviationFilter }}
          </span>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(item)" :class="getDeviationStyle(item)">
            {{ item.deviation_percent | deviationFilter }}%
          </span>
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {priceFilter, stopwatch, timeDeviation} from "@/js/api/filters/filters";
import qs from "qs";

export default {
  name: "PlanFactTable",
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
    priceFilter,
    stopwatch,
    timeDeviation,
    deviationFilter(v) {
      v = Math.abs(v);
      return priceFilter(v);
    }
  },
  methods: {
    getDeviationStyle(item) {
      return item.is_positive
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
