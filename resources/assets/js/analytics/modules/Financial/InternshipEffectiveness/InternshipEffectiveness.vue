<template>
  <div class="page-box">
    <div class="content-box">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Год работы</h1>
        <div class="flex items-center gap-2 ml-6">
          <a :href="excel" class="yo-button yo-button-ghost text-sm">
            <i class="pi pi-download mr-1" /> Excel
          </a>
          <button @click="print" class="yo-button yo-button-ghost text-sm">
            <i class="pi pi-print mr-1" /> Печать
          </button>
        </div>
      </div>

      <month-and-year-filter @change="filterChange" />

      <div class="mt-6">
        <empty-result v-if="isEmpty" />
        <internship-effectiveness-table
          v-else
          :from="from"
          :to="to"
          :sort="sort"
          :managers="managers"
          :periods="periods"
          @sort="sortChange"
        />
      </div>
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
