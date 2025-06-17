<template>
  <div class="page-box">
    <div class="content-box">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Задачи, закрытые за 24ч</h1>
        <div class="flex items-center gap-2 ml-6">
          <a :href="excel" class="yo-button yo-button-ghost text-sm">
            <i class="pi pi-download mr-1" /> Excel
          </a>
          <button @click="print" class="yo-button yo-button-ghost text-sm">
            <i class="pi pi-print mr-1" /> Печать
          </button>
        </div>
      </div>

      <period-filter @change="filterChange" />

      <div class="mt-6">
        <empty-result v-if="isEmpty" />
        <monitoring-closed-task-table
          v-else
          :from="from"
          :items="items"
          :to="to"
          :sort="sort"
          @sort="sortChange"
        />
      </div>
    </div>
  </div>
</template>


<script>

import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import MonitoringClosedTaskTable from "@/js/analytics/modules/Index/MonitoringClosedTask/MonitoringClosedTaskTable.vue";
import _ from "lodash";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import MonitoringTaskExecutionTimeTable
  from "@/js/analytics/modules/Index/MonitoringTaskExecutionTime/MonitoringTaskExecutionTimeTable.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "MonitoringClosedTask",
  components: {
    MonitoringTaskExecutionTimeTable,
    EmptyResult,
    PeriodFilter,
    MonitoringClosedTaskTable,
  },
  data() {
    const sort = objectStorage('analytics.monitoringClosedTask.sort', { column: null, direction: null })
    return {
      sort,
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
      return ApiAnalytics.getMonitoringClosedTaskReport(this.filter, this.sort);
    },
    from() {
      return PeriodsEnum.from(this.filter.period.type).getFromAndToDate(this.filter.period.from, this.filter.period.to).from;
    },
    to() {
      return PeriodsEnum.from(this.filter.period.type).getFromAndToDate(this.filter.period.from, this.filter.period.to).to;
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
      remember('analytics.monitoringClosedTask.sort', this.sort)
      this.getData()
    },
    async getData() {
      this.$loader.show()
      this.items = await ApiAnalytics.getMonitoringClosedTask(this.filter, this.sort) ?? [];
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
