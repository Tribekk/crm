<template>
  <div>
    <div class="flex items-center">
      <h1>Год работы</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <month-and-year-filter @change="filterChange"/>
      <empty-result v-if="isEmpty"/>
      <internship-effectiveness-table
        v-else
        :from="from"
        :managers="managers"
        :periods="periods"
        :to="to"
        :sort="sort"
        @sort="sortChange"
      />
    </div>
  </div>
</template>

<script>

import ApiAnalytics from "@/js/api/Analytics/Analytics";
import InternshipEffectivenessTable from "@/js/analytics/modules/Financial/InternshipEffectiveness/InternshipEffectivenessTable.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import MonthAndYearFilter from "@/js/analytics/components/MonthAndYearFilter.vue";
import ConsolidatedBanksTable from "@/js/analytics/modules/Financial/ConsolidatedBanks/ConsolidatedBanksTable.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "InternshipEffectiveness",
  components: {ConsolidatedBanksTable, MonthAndYearFilter, EmptyResult, InternshipEffectivenessTable},
  data() {
    const sort = objectStorage('analytics.internshipEffectiveness.sort', { column: null, direction: null })
    return {
      sort,
      filter: {},
      managers: [],
      periods: [],
    };
  },
  computed: {
    isEmpty() {
      return this.managers.length === 0;
    },
    excel() {
      return ApiAnalytics.getInternshipEffectivenessReport(this.filter, this.sort);
    },
    from() {
      return this.filter.period.from;
    },
    to() {
      return this.filter.period.to;
    },
  },
  methods: {
    filterChange(filter) {
      this.filter = {...this.filter, ...filter};
      this.getData()
    },
    sortChange(column, direction) {
      this.sort = { column, direction };
      remember('analytics.internshipEffectiveness.sort', this.sort)
      this.getData()
    },
    async getData() {
      this.$loader.show()
      const result = await ApiAnalytics.getInternshipEffectiveness(this.filter, this.sort) ?? [];
      this.managers = result.managers ?? [];
      this.periods = result.periods ?? [];
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
