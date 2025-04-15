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
          <td></td>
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
              <router-link
                :to="showTasks(user, curator)"
                class="text-black text-underline"
                v-tooltip="'Список задач'"
                target="_blank"
              >
                {{ user.fio }}
              </router-link>
            </td>
            <td>
              <router-link
                :to="showTasks(user, curator)"
                class="text-black text-underline"
                v-tooltip="'Список задач'"
                target="_blank"
              >
                {{ user.count | numberFilter }}
              </router-link>
            </td>
            <td>
              <router-link
                :to="showTasks(user, curator, true)"
                class="text-black text-underline"
                v-tooltip="'Список задач с ошибками'"
                target="_blank"
              >
                {{ user.with_errors_count | numberFilter }}
              </router-link>
            </td>
            <td :class="{'bg-danger': user.with_errors_count !== 0 && user.percent < 90}">
              <span v-if="user.with_errors_count !== 0">
                {{ user.percent | numberFilter }}%
              </span>
              <span v-else>
                -
              </span>
            </td>
            <td class="text-right">
              <router-link
                :to="showDeals(user, curator)"
                class="text-black text-underline"
                v-tooltip="'Список сделок'"
                target="_blank"
              >
                <i class="pi pi-briefcase" />
              </router-link>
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
    showTasks(user, curator, hasError) {
      const period = PeriodsEnum.from(this.filter.period.type).getFromAndToDate(this.filter.period.from, this.filter.period.to);
      let query = {
        finishDate: `${period.from};${period.to}`,
        responsible: user.id,
        curator: curator.id,
        statuses: `${TaskStatus.FINISHED.id}`,
        hasError
      };
      return {name: 'tasks', query};
    },
    showDeals(user, curator) {
      const period = PeriodsEnum.from(this.filter.period.type).getFromAndToDate(this.filter.period.from, this.filter.period.to);
      let query = {
        task_closed_at: `${period.from};${period.to}`,
        task_responsible: user.id,
        task_curator: curator.id,
        task_statuses: `${TaskStatus.FINISHED.id}`,
      };
      return {name: 'crm-deals', query};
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
