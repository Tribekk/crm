<template>
  <div>
    <div class="flex items-center">
      <h1>Отчет по ошибкам</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <period-filter @change="filterChange"/>
      <empty-result v-if="isEmpty"/>
      <error-report-table
        v-else
        :items="items"
        :from="from"
        :to="to"
        :sort="sort"
        @sort="sortChange"
      />
    </div>
  </div>
</template>

<script>

import ApiAnalytics from "@/js/api/Analytics/Analytics";
import _ from "lodash";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import ErrorReportTable from "@/js/analytics/modules/Index/ErrorReport/ErrorReportTable.vue";
import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import PlanFactTable from "@/js/analytics/modules/Index/PlanFact/PlanFactTable.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "ErrorReport",
  components: {
    PlanFactTable,
    ErrorReportTable,
    EmptyResult,
    PeriodFilter,
  },
  data() {
    const sort = objectStorage('analytics.errorReport.sort', { column: null, direction: null })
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
      return ApiAnalytics.getErrorReportReport(this.filter, this.sort);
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
      remember('analytics.errorReport.sort', this.sort)
      this.getData()
    },
    async getData() {
      this.$loader.show()
      this.items = await ApiAnalytics.getErrorReport(this.filter, this.sort) ?? [];
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
