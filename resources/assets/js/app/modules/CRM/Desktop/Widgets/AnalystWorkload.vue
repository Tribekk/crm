<template>
  <div class="pr-2">
    <div class="col-12 mt-6">
      <b>Нагрузка аналитиков</b>
    </div>
    <div class="col-12 mt-4">
      <table class="table text-sm">
        <thead>
        <tr>
          <td>ФИО куратора/аналитика</td>
          <td>Кол-во задач, шт.</td>
          <td>Количество времени по плану, ч.</td>
          <td>Расчётное время закрытия всех задач</td>
          <td></td>
        </tr>
        </thead>
        <tbody>
        <template v-for="curator in data">
          <tr class="font-bold">
            <td>{{ curator.fio }}</td>
            <td>{{ curator.task_count | numberFilter }}</td>
            <td v-tooltip="getEstimateTooltip(curator.estimate_sum)">{{ curator.estimate_in_hour_sum }}</td>
            <td></td>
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
                {{ user.task_count | numberFilter }}
              </router-link>
            </td>
            <td v-tooltip="getEstimateTooltip(user.estimate_sum)">{{ user.estimate_in_hour_sum }}</td>
            <td>{{ user.planned_finish_date | dateTimeFilter }}</td>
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
  name: "AnalystWorkload",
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
      this.data = await ApiWidgets.getAnalystWorkload(this.filter);
    },
    getEstimateTooltip(seconds) {
      return timeDeviation(seconds)
    },
    showTasks(item, curator) {
      const period = PeriodsEnum.from(this.filter.period.type);
      let query = {
        ...period.getFromAndToDate(this.filter.period.from, this.filter.period.to),
        curator: curator.id,
        responsible: item.id,
        statuses: `${TaskStatus.NEW.id},${TaskStatus.READY.id},${TaskStatus.PAUSED.id},${TaskStatus.RETURNED.id},${TaskStatus.EXECUTING.id},${TaskStatus.LUNCH.id},${TaskStatus.CHECK.id},${TaskStatus.VERIFIED.id}`,
        hasEstimate: true,
      };
      return {name: 'tasks', query};
    },
    showDeals(item, curator) {
      const period = PeriodsEnum.from(this.filter.period.type);
      let query = {
        ...period.getFromAndToDate(this.filter.period.from, this.filter.period.to),
        task_responsible: item.id,
        task_curator: curator.id,
        task_statuses: `${TaskStatus.NEW.id},${TaskStatus.READY.id},${TaskStatus.PAUSED.id},${TaskStatus.RETURNED.id},${TaskStatus.EXECUTING.id},${TaskStatus.LUNCH.id},${TaskStatus.CHECK.id},${TaskStatus.VERIFIED.id}`,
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
