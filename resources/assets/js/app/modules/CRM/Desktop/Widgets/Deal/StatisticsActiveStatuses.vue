<template>
  <div class="pr-2">
    <div class="col-12 mt-6">
      <b>Текущее кол-во сделок в активных статусах</b>
    </div>
    <div class="col-12 mt-1">
      <b>Клиенты в активной работе</b>
    </div>
    <div class="col-12 mt-4">
      <table class="table text-sm">
        <thead>
        <tr>
          <th>Статус</th>
          <th>Кол-во</th>
          <th>Сумма</th>
          <th>Бюджет</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="item in data">
          <td>{{ item.state_title }}</td>
          <td>
            <router-link :to="getRouteLink({ states: item.state })" class="text-black text-underline">
              {{ item.count | numberFilter }}
            </router-link>
          </td>
          <td>{{ item.sum | priceFilter }}</td>
          <td>{{ item.budget_company | priceFilter }}</td>
        </tr>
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
  name: "StatisticsActiveStatuses",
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
      this.data = await ApiWidgets.getActiveClientsStatusesStatistics(this.filter);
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
