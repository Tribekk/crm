<template>
  <div>
    <div class="flex items-center">
      <h1>Мониторинг времени выполнения задач</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <period-filter @change="filterChange"/>
      <div class="flex items-center mt-4 justify-space-between">
        <div class="flex items-center">
          <leader-filter @change="filterChange" class="mr-1"/>
          <manager-filter @change="filterChange" class="mr-1"/>
          <analytic-filter @change="filterChange" class="mr-1"/>
          <curator-filter @change="filterChange" class="mr-1"/>
        </div>
        <div class="w-full">
          <search-filter @change="filterChange" class="mr-1" placeholder="фильтр по ИНН, ОГРН, наименованию компании"/>
        </div>
      </div>
      <empty-result v-if="isEmpty"/>
      <monitoring-task-execution-time-table v-else :items="items"/>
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

export default {
  name: "MonitoringTaskExecutionTime",
  components: {
    SearchFilter,
    CuratorFilter,
    AnalyticFilter, ManagerFilter, LeaderFilter, PeriodFilter, EmptyResult, MonitoringTaskExecutionTimeTable},
  data() {
    return {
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
      return ApiAnalytics.getMonitoringTaskExecutionTimeReport(this.filter);
    },
  },
  methods: {
    filterChange(items) {
      const filter = {...this.filter, ...items}
      this.filter = {...filter}
      this.debounce()
    },
    async getData() {
      this.$loader.show()
      this.items = await ApiAnalytics.getMonitoringTaskExecutionTime(this.filter) ?? [];
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
