<template>
  <div>
    <div class="flex items-center">
      <h1>Контроль закрытых аналитиком задач</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <period-filter @change="filterChange"/>
      <empty-result v-if="isEmpty"/>
      <monitoring-closed-task-table v-else :from="from" :items="items" :to="to"/>
    </div>
  </div>
</template>

<script>

import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import MonitoringClosedTaskTable from "@analytics/modules/MonitoringClosedTask/MonitoringClosedTaskTable.vue";
import _ from "lodash";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";

export default {
  name: "MonitoringClosedTask",
  components: {
    EmptyResult,
    PeriodFilter,
    MonitoringClosedTaskTable,
  },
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
      return ApiAnalytics.getMonitoringClosedTaskReport(this.filter);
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
    async getData() {
      this.$loader.show();
      this.items = await ApiAnalytics.getMonitoringClosedTask(this.filter) ?? [];
      this.$emit('load')
      this.$loader.hide();
    },
    print() {
      window.print();
    },
  },
}
</script>
