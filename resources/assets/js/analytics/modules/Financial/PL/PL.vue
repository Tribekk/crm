<template>
  <div class="page-box">
    <div class="content-box">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">P&amp;L</h1>
        <div class="flex items-center gap-2 ml-6">
          <a :href="excel" class="btn btn-primary btn-sm">
            <i class="pi pi-download mr-1" /> Excel
          </a>
          <button @click="print" class="btn btn-primary btn-sm">
            <i class="pi pi-print mr-1" /> Печать
          </button>
        </div>
      </div>

      <period-filter @change="filterChange" />

      <div class="flex flex-wrap gap-2 mt-4">
        <manager-filter @change="filterChange" />
        <leader-filter @change="filterChange" />
        <profile-type-filter @change="filterChange" />
        <issued-channel-filter @change="filterChange" />
      </div>

      <div class="mt-6">
        <empty-result v-if="isEmpty" />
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
import {objectStorage, remember} from "@/js/api/utils/storage";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";

export default {
  name: "PL",
  components: {
    PeriodFilter,
    IssuedChannelFilter,
    ProfileTypeFilter, LeaderFilter, ManagerFilter, EmptyResult, MonthAndYearFilter, PLTable
  },
  data() {
    const sort = objectStorage('analytics.pl.sort', {column: null, direction: null})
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
      return this.filter.period.from;
    },
    to() {
      return this.filter.period.to;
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
      remember('analytics.pl.sort', this.sort)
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
