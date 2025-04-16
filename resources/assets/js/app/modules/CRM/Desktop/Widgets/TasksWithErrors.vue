<template>
  <div class="pr-2">
    <div class="col-12 mt-6">
      <b>Задачи с ошибками</b>
    </div>
    <div class="col-12 mt-4">
      <table class="table text-sm">
        <thead>
        <tr>
          <td>ФИО куратора/аналитика</td>
          <td>Кол-во задач, шт.</td>
          <td>Кол-во задач с ошибкой, шт.</td>
          <td>%</td>
        </tr>
        </thead>
        <tbody>
        <template v-for="curator in data">
          <tr class="font-bold">
            <td>{{ curator.fio }}</td>
            <td>{{ curator.count | numberFilter }}</td>
            <td>{{ curator.with_errors_count | numberFilter }}</td>
            <td :class="{'bg-danger': curator.with_errors_count !== 0 && curator.percent < 90}">
              <span v-if="curator.with_errors_count !== 0">
                {{ curator.percent | numberFilter }}%
              </span>
              <span v-else>
                -
              </span>
            </td>
            <td></td>
          </tr>
          <tr v-for="user in curator.persons">
            <td>
              {{ user.fio }}
            </td>
            <td>
              {{ user.count | numberFilter }}
            </td>
            <td>
              {{ user.with_errors_count | numberFilter }}
            </td>
            <td :class="{'bg-danger': user.with_errors_count !== 0 && user.percent < 90}">
              <span v-if="user.with_errors_count !== 0">
                {{ user.percent | numberFilter }}%
              </span>
              <span v-else>
                -
              </span>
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
  name: "TasksWithErrors",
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
      this.data = await ApiWidgets.getTasksWithErrors(this.filter);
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
