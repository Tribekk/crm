<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr class="bg-second-0">
        <th class="bg-second-0">Куратор отдела аналитики</th>
        <th class="bg-second-0">Аналитик</th>
        <th class="bg-second-0">Кол-во закрытых задач</th>
        <th class="bg-second-0">Время плановое, итого</th>
        <th class="bg-second-0">Время фактическое, итого</th>
        <th class="bg-second-0">Отклонение, ч.</th>
        <th class="bg-second-0">Отклонение, %</th>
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
        <td>{{ item.estimate | priceFilter }}</td>
        <td>{{ item.lead_time | priceFilter }}</td>
        <td>
          <span v-tooltip="getDeviationTooltip(item)" :class="getDeviationStyle(item)">
            {{ item.deviation_in_hours }}
          </span>
        </td>
        <td>
          <span v-tooltip="getDeviationTooltip(item)" :class="getDeviationStyle(item)">
            {{ item.deviation_percent }}%
          </span>
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import {priceFilter, timeDeviation} from "@/js/api/filters/filters";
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
    timeDeviation,
    deviationFilter(v) {
      v = Math.abs(v);
      return priceFilter(v);
    }
  },
  methods: {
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
