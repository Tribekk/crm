<template>
  <div class="page-box">
    <div class="content-box">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Сводка</h1>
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
        <task-summary-table
          v-else
          :from="from"
          :data="data"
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
import _ from "lodash";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import LeaderFilter from "@/js/analytics/components/LeaderFilter.vue";
import ErrorReportTable from "@/js/analytics/modules/Index/ErrorReport/ErrorReportTable.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";
import TaskSummaryTable from "@/js/analytics/modules/Index/TaskSummary/TaskSummaryTable.vue";

export default {
  name: "TaskSummary",
  components: {
    TaskSummaryTable,
    ErrorReportTable,
    LeaderFilter,
    EmptyResult,
    PeriodFilter,
  },
  data() {
    const sort = objectStorage('analytics.taskSummary.sort', {column: null, direction: null})
    return {
      sort,
      filter: {},
      data: {
        items: []
      },
      debounce: _.debounce(this.getData, 300, {trailing: true}),
    };
  },
  computed: {
    isEmpty() {
      return this.data.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getTaskSummaryReport(this.filter, this.sort);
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
      this.sort = {column, direction};
      remember('analytics.taskSummary.sort', this.sort)
      this.getData()
    },
    async getData() {
      this.$loader.show()
      this.data = await ApiAnalytics.getTaskSummary(this.filter, this.sort) ?? {
        items: []
      };
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
