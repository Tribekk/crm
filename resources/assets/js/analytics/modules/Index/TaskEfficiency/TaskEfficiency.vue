<template>
  <div class="page-box">
    <div class="content-box">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold" v-tooltip="{content:'Эффективность'}">
          Эффективность задач, поставленных ОП в ОА
        </h1>
        <div class="flex items-center gap-2 ml-6">
          <a :href="excel" class="yo-button yo-button-ghost text-sm">
            <i class="pi pi-download mr-1" /> Excel
          </a>
          <button @click="print" class="yo-button yo-button-ghost text-sm">
            <i class="pi pi-print mr-1" /> Печать
          </button>
        </div>
      </div>

      <period-filter @change="filterChange" class="mb-4" />
      <leader-filter @change="filterChange" class="mb-6" />

      <empty-result v-if="isEmpty" />
      <task-efficiency-table
        v-else
        :from="from"
        :to="to"
        :data="data"
        :sort="sort"
        @sort="sortChange"
      />
    </div>
  </div>
</template>


<script>

import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import TaskEfficiencyTable from "@/js/analytics/modules/Index/TaskEfficiency/TaskEfficiencyTable.vue";
import _ from "lodash";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import LeaderFilter from "@/js/analytics/components/LeaderFilter.vue";
import ErrorReportTable from "@/js/analytics/modules/Index/ErrorReport/ErrorReportTable.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "TaskEfficiency",
  components: {
    ErrorReportTable,
    LeaderFilter,
    EmptyResult,
    PeriodFilter,
    TaskEfficiencyTable
  },
  data() {
    const sort = objectStorage('analytics.taskEfficiency.sort', {column: null, direction: null})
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
      return ApiAnalytics.getTaskEfficiencyReport(this.filter, this.sort);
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
      remember('analytics.taskEfficiency.sort', this.sort)
      this.getData()
    },
    async getData() {
      this.$loader.show()
      this.data = await ApiAnalytics.getTaskEfficiency(this.filter, this.sort) ?? {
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
