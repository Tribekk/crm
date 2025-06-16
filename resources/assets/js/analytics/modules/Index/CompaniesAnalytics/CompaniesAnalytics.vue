<template>
  <div>
    <div class="flex items-center">
      <h1 v-tooltip="{content:'Эффективность'}">Компании в аналитике</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <period-filter @change="filterChange"/>
      <div class="flex items-center mt-4">
        <manager-filter @change="filterChange" class="mr-1"/>
        <leader-filter @change="filterChange" class="mr-1"/>
      </div>
      <empty-result v-if="isEmpty"/>
      <companies-analytics-table
        v-else
        :from="from"
        :data="data"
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
import CompaniesAnalyticsTable from "@/js/analytics/modules/Index/CompaniesAnalytics/CompaniesAnalyticsTable.vue";
import _ from "lodash";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import LeaderFilter from "@/js/analytics/components/LeaderFilter.vue";
import ErrorReportTable from "@/js/analytics/modules/Index/ErrorReport/ErrorReportTable.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";
import ManagerFilter from "@/js/analytics/components/ManagerFilter.vue";

export default {
  name: "CompaniesAnalytics",
  components: {
    ManagerFilter,
    ErrorReportTable,
    LeaderFilter,
    EmptyResult,
    PeriodFilter,
    CompaniesAnalyticsTable
  },
  data() {
    const sort = objectStorage('analytics.companiesAnalytics.sort', {column: null, direction: null})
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
      return ApiAnalytics.getCompaniesAnalyticsReport(this.filter, this.sort);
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
      remember('analytics.companiesAnalytics.sort', this.sort)
      this.getData()
    },
    async getData() {
      this.$loader.show()
      this.data = await ApiAnalytics.getCompaniesAnalytics(this.filter, this.sort) ?? {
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
