<template>
  <div class="pr-2">
    <div class="col-12 mt-6">
      <b>Сделки по менеджерам</b>
    </div>
    <div class="col-12 mt-1">
      <b>Клиенты в активной работе</b>
    </div>
    <div class="col-12 mt-4">
      <table class="table text-sm">
        <thead>
        <tr>
          <th>Менеджер</th>
          <th>Кол-во</th>
          <th>Сумма</th>
          <th>Бюджет</th>
        </tr>
        </thead>
        <tbody>
        <template v-for="department in data">
          <tr class="font-bold">
            <td>{{ department.department_title }}</td>
            <td>
              <router-link :to="getRouteLink({ departments: department.department_id })"
                           class="text-black text-underline">
                {{ department.count | numberFilter }}
              </router-link>
            </td>
            <td>{{ department.sum | priceFilter }}</td>
            <td>{{ department.budget_company | priceFilter }}</td>
          </tr>
          <tr v-for="manager in department.managers">
            <td>{{ manager.manager_fio }}</td>
            <td>
              <router-link :to="getRouteLink({ managers: manager.manager_id })" class="text-black text-underline">
                {{ manager.count | numberFilter }}
              </router-link>
            </td>
            <td>{{ manager.sum | priceFilter }}</td>
            <td>{{ manager.budget_company | priceFilter }}</td>
          </tr>
        </template>
        </tbody>
      </table>
    </div>
  </div>
</template>
<script>

import {numberFilter, priceFilter} from "@/js/api/filters/filters";
import _ from "lodash";
import ApiWidgets from "@/js/api/Analytics/Widgets";
import {PeriodsEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "StatisticsActiveCreatedManagers",
  filters: {
    priceFilter,
    numberFilter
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
      this.data = await ApiWidgets.getActiveClientsCreatedManagersStatistics(this.filter);
    },
    getRouteLink(query = {}) {
      const period = PeriodsEnum.from(this.filter.period.type).getFromAndToDate(this.filter.period.from, this.filter.period.to)
      query = {
        ...query,
        createdAt: `${period.from};${period.to}`,
      };
      if ((this.filter.managers.selected?.length ?? 0) !== 0) {
        query.managers = this.filter.managers.selected.join();
      }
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
