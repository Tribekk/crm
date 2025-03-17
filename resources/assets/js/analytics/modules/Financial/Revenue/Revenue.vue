<template>
  <div>
    <div class="flex items-center">
      <h1>Еженедельный отчет по выручке</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <div>
        <month-and-year-filter @change="filterChange"/>
      </div>
      <empty-result v-if="isEmpty" />
      <revenue-table v-else :from="from" :items="items" :to="to"/>
    </div>
  </div>
</template>

<script>

import RevenueTable from "@/js/analytics/modules/Financial/Revenue/RevenueTable.vue";
import moment from "moment";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import MonthAndYearFilter from "@/js/analytics/components/MonthAndYearFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";

export default {
  name: "Revenue",
  components: {EmptyResult, MonthAndYearFilter, RevenueTable},
  data() {
    return {
      filter: {},
      items: [],
    };
  },
  computed: {
    isEmpty() {
      return this.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getRevenueReport(this.filter);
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
    async getData() {
      this.$loader.show()
      this.items = await ApiAnalytics.getRevenue(this.filter) ?? [];
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
