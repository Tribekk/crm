<template>
  <div class="pr-2">
    <div class="col-12 mt-6">
      <b>Выполнено за сегодняшний день</b>
    </div>
    <div class="col-12 mt-4">
      <table class="table text-sm">
        <thead>
        <tr>
          <td>ФИО куратора/аналитика</td>
          <td>Кол-во закрытых задач, шт.</td>
          <td>Затраченное время закрытых задач, ч.</td>
          <td>Затраченное время всего, ч.</td>
        </tr>
        </thead>
        <tbody>
        <template v-for="curator in data">
          <tr class="font-bold">
            <td>{{ curator.fio }}</td>
            <td>{{ curator.count | numberFilter }}</td>
            <td>{{ curator.finished_estimate | stopwatchInMinutes }}</td>
            <td>{{ curator.estimate | stopwatchInMinutes }}</td>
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
            <td>{{ user.finished_estimate | stopwatchInMinutes }}</td>
            <td>{{ user.estimate | stopwatchInMinutes }}</td>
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

import {numberFilter, priceFilter, timeDeviation, dateTimeFilter, stopwatchInMinutes} from "@/js/api/filters/filters";
import _ from "lodash";
import ApiWidgets from "@/js/api/Analytics/Widgets";
import {PeriodsEnum, TaskStatus} from "@/js/api/Enums/EnumList";

export default {
  name: "CompletedToday",
  filters: {
    priceFilter,
    numberFilter,
    dateTimeFilter,
    stopwatchInMinutes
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
      this.data = await ApiWidgets.getCompletedToday(this.filter);
    },
    showTasks(user, curator) {
      const period = PeriodsEnum.TODAY.getFromAndToDate();
      let query = {
        finishDate: `${period.from};${period.to}`,
        responsible: user.id,
        curator: curator.id,
        statuses: `${TaskStatus.FINISHED.id}`,
      };
      return {name: 'tasks', query};
    },
    showDeals(user, curator) {
      const period = PeriodsEnum.TODAY.getFromAndToDate();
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
