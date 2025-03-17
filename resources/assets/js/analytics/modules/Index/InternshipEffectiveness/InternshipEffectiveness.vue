<template>
  <div>
    <div class="flex items-center">
      <h1>Эффективность стажировки</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <month-and-year-filter @change="filterChange"/>
      <empty-result v-if="isEmpty"/>
      <internship-effectiveness-table v-else :from="from" :managers="managers" :periods="periods" :to="to"/>
    </div>
  </div>
</template>

<script>

import moment from "moment";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import InternshipEffectivenessTable from "@/js/analytics/modules/Index/InternshipEffectiveness/InternshipEffectivenessTable.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import MonthAndYearFilter from "@/js/analytics/components/MonthAndYearFilter.vue";

export default {
  name: "InternshipEffectiveness",
  components: {MonthAndYearFilter, EmptyResult, InternshipEffectivenessTable},
  data() {
    return {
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
      return ApiAnalytics.getInternshipEffectivenessReport(this.filter);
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
      const result = await ApiAnalytics.getInternshipEffectiveness(this.filter) ?? [];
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
