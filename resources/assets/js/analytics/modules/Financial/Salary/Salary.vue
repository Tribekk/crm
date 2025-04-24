<template>
  <div>
    <div class="flex items-center">
      <h1>Зарплата МОП</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <month-and-year-filter @change="filterChange"/>
      <empty-result v-if="isEmpty"/>
      <salary-table
        v-else
        :data="data"
        :from="from"
        :to="to"
        :sort="sort"
        @sort="sortChange"
        @update="onUpdate"
      />
    </div>
  </div>
</template>

<script>

import ApiAnalytics from "@/js/api/Analytics/Analytics";
import SalaryTable from "@/js/analytics/modules/Financial/Salary/SalaryTable.vue";
import MonthAndYearFilter from "@/js/analytics/components/MonthAndYearFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "Salary",
  components: {EmptyResult, MonthAndYearFilter, SalaryTable},
  data() {
    const sort = objectStorage('analytics.salary.sort', { column: null, direction: null })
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
      return ApiAnalytics.getSalaryReport(this.filter, this.sort);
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
      remember('analytics.salary.sort', this.sort)
      this.getData()
    },
    async getData() {
      this.$loader.show()
      this.data = await ApiAnalytics.getSalary(this.filter, this.sort) ?? [];
      this.$emit('load')
      this.$loader.hide()
    },
    async onUpdate() {
      const response = await ApiAnalytics.getSalary(this.filter, this.sort) ?? [];
      this.data = {
        ...this.data,
        total: response.total
      }
    },
    print() {
      window.print();
    },
  },
}
</script>
