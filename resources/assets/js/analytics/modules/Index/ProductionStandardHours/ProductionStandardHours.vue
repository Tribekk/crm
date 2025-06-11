<template>
  <div class="page-box">
    <div class="content-box">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Выработка нормы часов за месяц</h1>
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
        <production-standard-hours-table
          v-else
          :items="items"
          :sort="sort"
          @sort="sortChange"
        />
      </div>
    </div>
  </div>
</template>


<script>

import ApiAnalytics from "@/js/api/Analytics/Analytics";
import ProductionStandardHoursTable from "@/js/analytics/modules/Index/ProductionStandardHours/ProductionStandardHoursTable.vue";
import _ from "lodash";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import PlanFactTable from "@/js/analytics/modules/Index/PlanFact/PlanFactTable.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "ProductionStandardHours",
  components: {
    PlanFactTable,
    EmptyResult,
    PeriodFilter,
    ProductionStandardHoursTable,
  },
  data() {
    const sort = objectStorage('analytics.productionStandardHours.sort', { column: null, direction: null })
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
      return ApiAnalytics.getProductionStandardHoursReport(this.filter, this.sort);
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
      remember('analytics.productionStandardHours.sort', this.sort)
      this.getData()
    },
    async getData() {
      this.$loader.show()
      this.items = await ApiAnalytics.getProductionStandardHours(this.filter, this.sort) ?? [];
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
