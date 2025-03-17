<template>
  <div>
    <div class="flex items-center">
      <h1>Выданные гарантии</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <month-and-year-filter @change="filterChange"/>
      <empty-result v-if="isEmpty"/>
      <issued-bg-table v-else :data="data" :from="from" :to="to"/>
    </div>
  </div>
</template>
<script>

import IssuedBgTable from "@/js/analytics/modules/Index/IssuedBg/IssuedBgTable.vue";
import moment from "moment/moment";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import MonthAndYearFilter from "@/js/analytics/components/MonthAndYearFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";

export default {
  name: "IssuedBg",
  components: {EmptyResult, MonthAndYearFilter, IssuedBgTable},
  data() {
    return {
      filter: {},
      data: {items: []},
    };
  },
  computed: {
    isEmpty() {
      return this.data.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getIssuedBgReport(this.filter);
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
      const response = await ApiAnalytics.getIssuedBg(this.filter);
      this.data = {...response};
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
