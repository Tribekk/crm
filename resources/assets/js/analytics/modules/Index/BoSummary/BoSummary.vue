<template>
  <div>
    <div class="flex items-center">
      <h1>Сводка БО</h1>
      <a :href="excel" class="btn btn-sm ml-4">
        <i class="pi pi-download mr-2"></i>Excel
      </a>
      <button class="btn btn-sm ml-2" @click="print">
        <i class="pi pi-print mr-2"></i>Печать
      </button>
    </div>
    <div class="mt-4">
      <period-filter @change="filterChange" />
      <empty-result v-if="isEmpty" />
      <bo-summary-table
        v-else
        :items="items"
        :sort="sort"
        @sort="sortChange"
      />
    </div>
  </div>
</template>

<script>
import _ from "lodash";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import BoSummaryTable from "@/js/analytics/modules/Index/BoSummary/BoSummaryTable.vue";
import { objectStorage, remember } from "@/js/api/utils/storage";

export default {
  name: "BoSummary",
  components: {
    PeriodFilter,
    EmptyResult,
    BoSummaryTable,
  },
  data() {
    const sort = objectStorage('analytics.boSummary.sort', { column: null, direction: null })
    return {
      sort,
      filter: {},
      items: [],
      debounce: _.debounce(this.getData, 300, { trailing: true }),
    };
  },
  computed: {
    isEmpty() {
      return this.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getBoSummaryReport(this.filter, this.sort);
    },
  },
  methods: {
    filterChange(items) {
      this.filter = { ...this.filter, ...items };
      this.debounce();
    },
    sortChange(column, direction) {
      this.sort = { column, direction };
      remember('analytics.boSummary.sort', this.sort);
      this.getData();
    },
    async getData() {
      this.$loader.show();
      this.items = await ApiAnalytics.getBoSummary(this.filter, this.sort) ?? [];
      this.$emit('load');
      this.$loader.hide();
    },
    print() {
      window.print();
    },
  },
};
</script>
