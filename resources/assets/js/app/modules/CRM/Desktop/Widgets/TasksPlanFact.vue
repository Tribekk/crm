<template>
  <div class="pr-2">
    <div class="col-12 mt-6">
      <b>Задачи: план/факт</b>
    </div>
    <div class="col-12 mt-4">
      <table class="table text-sm">
        <thead>
        <tr>
          <td>ФИО куратора/аналитика</td>
          <td>Оценка, ч</td>
          <td>Время выполнения, ч</td>
          <td>%</td>
        </tr>
        </thead>
        <tbody>
        <template v-for="curator in data">
          <tr class="font-bold">
            <td>{{ curator.fio }}</td>
            <td v-tooltip="getEstimateTooltip(curator.estimate)">{{ curator.estimate_in_hours | numberFilter }}</td>
            <td v-tooltip="getEstimateTooltip(curator.counted)">{{ curator.counted_in_hours | numberFilter }}</td>
            <td :class="{'bg-danger': curator.percent > 10}">
              {{ curator.percent | numberFilter }}%
            </td>
            <td></td>
          </tr>
          <tr v-for="user in curator.persons">
            <td>
              {{ user.fio }}
            </td>
            <td v-tooltip="getEstimateTooltip(user.estimate)">
              {{ user.estimate_in_hours | numberFilter }}
            </td>
            <td v-tooltip="getEstimateTooltip(user.counted)">
              {{ user.counted_in_hours | numberFilter }}
            </td>
            <td :class="{'bg-danger': user.percent > 10}">
              {{ user.percent | numberFilter }}%
            </td>
          </tr>
        </template>
        </tbody>
      </table>
    </div>
  </div>
</template>
<script>

import {numberFilter, priceFilter, timeDeviation, dateTimeFilter} from "@/js/api/filters/filters";
import _ from "lodash";
import ApiWidgets from "@/js/api/Analytics/Widgets";
import {PeriodsEnum, TaskStatus} from "@/js/api/Enums/EnumList";

export default {
  name: "TasksPlanFact",
  filters: {
    priceFilter,
    numberFilter,
    dateTimeFilter,
  },
  props: {
    filter: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      data: [],
      debounce: _.debounce(this.getStatistics, 300, {trailing: true}),
    }
  },
  mounted() {
    this.debounce();
  },
  methods: {
    async refresh() {
      this.debounce();
    },
    async getStatistics() {
      this.data = await ApiWidgets.getTasksPlanFact(this.filter);
    },
    getEstimateTooltip(seconds) {
      return timeDeviation(seconds)
    },
  },
}
</script>

<style lang="scss" scoped>
.table {
  td {
    padding: 0.15rem;
  }
}
</style>
