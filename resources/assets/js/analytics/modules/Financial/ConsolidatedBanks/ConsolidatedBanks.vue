<template>
  <div>
    <div class="flex items-center">
      <h1>Сводный отчет по банкам</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <month-and-year-filter @change="filterChange"/>
      <empty-result v-if="isEmpty"/>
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
</template>

<script>

import moment from "moment";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import ConsolidatedBanksTable from "@/js/analytics/modules/Financial/ConsolidatedBanks/ConsolidatedBanksTable.vue";
import MonthAndYearFilter from "@/js/analytics/components/MonthAndYearFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";

export default {
  name: "ConsolidatedBanks",
  components: {EmptyResult, MonthAndYearFilter, ConsolidatedBanksTable},
  data() {
    const sort = localStorage.getItem('analytics.consolidatedBanks.sort')
      ? JSON.parse(localStorage.getItem('analytics.consolidatedBanks.sort'))
      : { column: null, direction: null };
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
      return `${this.filter.year}-${this.filter.month}-01`;
    },
    to() {
      return moment(this.from).endOf('month').format('YYYY-MM-DD');
    },
  },
  methods: {
    filterChange(filter) {
      this.filter = {...this.filter, ...filter};
      this.getData()
    },
    sortChange(column, direction) {
      this.sort = { column, direction };
      localStorage.setItem('analytics.consolidatedBanks.sort', JSON.stringify(this.sort))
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
