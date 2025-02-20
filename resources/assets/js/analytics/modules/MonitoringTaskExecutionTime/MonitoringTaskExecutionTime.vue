<template>
  <div>
    <div class="flex items-center">
      <h1>Мониторинг времени выполнения задач</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <period-filter @change="filterChange"/>
      <empty-result v-if="isEmpty"/>
      <monitoring-task-execution-time-table v-else :items="items"/>
    </div>
  </div>
</template>

<script>

import ApiAnalytics from "@/js/api/Analytics/Analytics";
import MonitoringTaskExecutionTimeTable
  from "@analytics/modules/MonitoringTaskExecutionTime/MonitoringTaskExecutionTimeTable.vue";
import _ from "lodash";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";

export default {
  name: "MonitoringTaskExecutionTime",
  components: {PeriodFilter, EmptyResult, MonitoringTaskExecutionTimeTable},
  data() {
    return {
      filter: {},
      items: [],
      debounce: _.debounce(this.getData, 300, {trailing: true}),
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
      this.$loader.show();
      this.items = await ApiAnalytics.getMonitoringTaskExecutionTime(this.filter) ?? [];
      this.$emit('load')
      this.$loader.hide();
    },
    print() {
      window.print();
    },
  },
}
</script>
