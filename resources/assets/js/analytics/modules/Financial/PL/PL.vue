<template>
  <div>
    <div class="flex items-center">
      <h1>P&L</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <month-and-year-filter @change="filterChange"/>
      <div class="flex items-center mt-4">
        <manager-filter @change="filterChange" class="mr-1"/>
        <leader-filter @change="filterChange" class="mr-1"/>
        <profile-type-filter @change="filterChange" class="mr-1"/>
        <issued-channel-filter @change="filterChange" class="mr-1"/>
      </div>
      <empty-result v-if="isEmpty"/>
      <p-l-table
        v-else
        :from="from"
        :data="data"
        :to="to"
        :sort="sort"
        @sort="sortChange"
      />
    </div>
  </div>
</template>

<script>

import PLTable from "@/js/analytics/modules/Financial/PL/PLTable.vue";
import moment from "moment";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import MonthAndYearFilter from "@/js/analytics/components/MonthAndYearFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import ManagerFilter from "@/js/analytics/components/ManagerFilter.vue";
import LeaderFilter from "@/js/analytics/components/LeaderFilter.vue";
import _ from "lodash";
import ProfileTypeFilter from "@/js/analytics/components/ProfileTypeFilter.vue";
import IssuedChannelFilter from "@/js/analytics/components/IssuedChannelFilter.vue";

export default {
  name: "PL",
  components: {
    IssuedChannelFilter,
    ProfileTypeFilter, LeaderFilter, ManagerFilter, EmptyResult, MonthAndYearFilter, PLTable
  },
  data() {
    const sort = localStorage.getItem('analytics.pl.sort')
      ? JSON.parse(localStorage.getItem('analytics.pl.sort'))
      : {column: null, direction: null};
    return {
      sort,
      filter: {},
      data: { items: [] },
      debounce: _.debounce(this.getData, 300, {trailing: true}),
    };
  },
  computed: {
    isEmpty() {
      return this.data.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getPLReport(this.filter, this.sort);
    },
    from() {
      return `${this.filter.year}-${this.filter.month}-01`;
    },
    to() {
      return moment(this.from).endOf('month').format('YYYY-MM-DD');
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
      localStorage.setItem('analytics.pl.sort', JSON.stringify(this.sort))
      this.debounce()
    },
    async getData() {
      this.$loader.show()
      this.data = await ApiAnalytics.getPL(this.filter, this.sort) ?? {
        items: []
      };
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
