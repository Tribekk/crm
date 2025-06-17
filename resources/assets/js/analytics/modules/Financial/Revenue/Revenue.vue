<template>
  <div class="page-box">
    <div class="content-box">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Еженедельный отчет по выручке</h1>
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
        <revenue-table
          v-else
          :items="items"
          :from="from"
          :to="to"
          :sort="sort"
          @sort="sortChange"
        />
      </div>
    </div>
  </div>
</template>


<script>

import RevenueTable from "@/js/analytics/modules/Financial/Revenue/RevenueTable.vue";
import moment from "moment";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import MonthAndYearFilter from "@/js/analytics/components/MonthAndYearFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "Revenue",
  components: {EmptyResult, MonthAndYearFilter, RevenueTable},
  data() {
    const sort = objectStorage('analytics.revenue.sort', { column: null, direction: null })
    return {
      sort,
      filter: {},
      items: [],
    };
  },
  computed: {
    isEmpty() {
      return this.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getRevenueReport(this.filter, this.sort);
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
      remember('analytics.revenue.sort', this.sort)
      this.getData()
    },
    async getData() {
      this.$loader.show()
      this.items = await ApiAnalytics.getRevenue(this.filter, this.sort) ?? [];
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
