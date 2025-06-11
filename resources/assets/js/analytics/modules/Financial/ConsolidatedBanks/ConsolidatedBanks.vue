<template>
  <div class="page-box">
    <div class="content-box">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Сводный отчет по банкам</h1>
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
        <consolidated-banks-table
          v-else
          :data="data"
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

import moment from "moment";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import ConsolidatedBanksTable from "@/js/analytics/modules/Financial/ConsolidatedBanks/ConsolidatedBanksTable.vue";
import MonthAndYearFilter from "@/js/analytics/components/MonthAndYearFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "ConsolidatedBanks",
  components: {EmptyResult, MonthAndYearFilter, ConsolidatedBanksTable},
  data() {
    const sort = objectStorage('analytics.consolidatedBanks.sort', { column: null, direction: null })
    return {
      sort,
      filter: {},
      data: {
        items: [],
      },
    };
  },
  computed: {
    isEmpty() {
      return this.data.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getConsolidatedBanksReport(this.filter, this.sort);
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
      remember('analytics.consolidatedBanks.sort', this.sort)
      this.getData()
    },
    async getData() {
      this.$loader.show()
      this.data = await ApiAnalytics.getConsolidatedBanks(this.filter, this.sort) ?? [];
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
