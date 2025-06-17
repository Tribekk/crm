<template>
  <div class="page-box">
    <div class="content-box">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Мониторинг времени выполнения задач </h1>
        <div class="flex items-center gap-2 ml-6">
          <a :href="excel" class="yo-button yo-button-ghost text-sm"><i class="pi pi-download mr-1"></i>Excel</a>
          <button class="yo-button yo-button-ghost text-sm" @click="print">
            <i class="pi pi-print mr-1"></i>Печать
          </button>
        </div>
      </div>

      <period-filter @change="filterChange" />

      <div class="flex flex-wrap gap-2 mt-4">
        <leader-filter @change="filterChange" />
        <manager-filter @change="filterChange" />
        <analytic-filter @change="filterChange" />
        <curator-filter @change="filterChange" />
        <search-filter
          @change="filterChange"
          placeholder="Фильтр по ИНН, ОГРН, наименованию компании"
          class="flex-1 min-w-[300px]"
        />
      </div>

      <div class="mt-6">
        <empty-result v-if="isEmpty" />
        <monitoring-task-execution-time-table
          v-else
          :items="items"
          :sort="sort"
          @sort="sortChange"
        />
      </div>
    </div>
  </div>
</template>


<script>

import ApiAnalytics from "@/js/api/Analytics/Analytics";
import MonitoringTaskExecutionTimeTable
  from "@/js/analytics/modules/Index/MonitoringTaskExecutionTime/MonitoringTaskExecutionTimeTable.vue";
import _ from "lodash";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";
import LeaderFilter from "@/js/analytics/components/LeaderFilter.vue";
import ManagerFilter from "@/js/analytics/components/ManagerFilter.vue";
import AnalyticFilter from "@/js/analytics/components/AnalyticFilter.vue";
import CuratorFilter from "@/js/analytics/components/CuratorFilter.vue";
import SearchFilter from "@/js/analytics/components/SearchFilter.vue";
import SalaryTable from "@/js/analytics/modules/Financial/Salary/SalaryTable.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "MonitoringTaskExecutionTime",
  components: {
    SalaryTable,
    SearchFilter,
    CuratorFilter,
    AnalyticFilter, ManagerFilter, LeaderFilter, PeriodFilter, EmptyResult, MonitoringTaskExecutionTimeTable},
  data() {
    const sort = objectStorage('analytics.monitoringTaskExecutionTime.sort', { column: null, direction: null })
    return {
      sort,
      filter: {},
      items: [],
      debounce: _.debounce(this.getData, 500, {trailing: true}),
    };
  },
  computed: {
    isEmpty() {
      return this.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getMonitoringTaskExecutionTimeReport(this.filter, this.sort);
    },
  },
  methods: {
    filterChange(items) {
      const filter = {...this.filter, ...items}
      this.filter = {...filter}
      this.debounce()
    },
    sortChange(column, direction) {
      this.sort = { column, direction };
      remember('analytics.monitoringTaskExecutionTime.sort', this.sort)
      this.getData()
    },
    async getData() {
      this.$loader.show()
      this.items = await ApiAnalytics.getMonitoringTaskExecutionTime(this.filter, this.sort) ?? [];
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
