<template>
  <div>
    <div class="flex items-center">
      <h1>Задачи, закрытые за 24ч</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <period-filter @change="filterChange"/>
      <empty-result v-if="isEmpty"/>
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
