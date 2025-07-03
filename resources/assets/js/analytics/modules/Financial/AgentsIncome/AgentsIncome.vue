<template>
  <div>
    <div class="flex items-center">
      <h1>Доход агентов</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <month-and-year-filter @change="filterChange"/>
      <div class="flex items-center mt-4">
        <issued-channel-filter @change="filterChange" class="mr-1"/>
      </div>
      <empty-result v-if="isEmpty"/>
      <agents-income-table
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

import ApiAnalytics from "@/js/api/Analytics/Analytics";
import MonthAndYearFilter from "@/js/analytics/components/MonthAndYearFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";
import AgentsIncomeTable from "@/js/analytics/modules/Financial/AgentsIncome/AgentsIncomeTable.vue";
import IssuedChannelFilter from "@/js/analytics/components/IssuedChannelFilter.vue";
import _ from "lodash";

export default {
  name: "AgentsIncome",
  components: {IssuedChannelFilter, AgentsIncomeTable, EmptyResult, MonthAndYearFilter},
  data() {
    const sort = objectStorage('analytics.agentsIncome.sort', { column: null, direction: null })
    return {
      sort,
      filter: {},
      data: {
        items: [],
      },
      debounce: _.debounce(this.getData, 300, {trailing: true}),
    };
  },
  computed: {
    isEmpty() {
      return this.data.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getAgentsIncomeReport(this.filter, this.sort);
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
      this.filter = {...this.filter, ...filter}
      this.debounce()
    },
    sortChange(column, direction) {
      this.sort = { column, direction };
      remember('analytics.agentsIncome.sort', this.sort)
      this.debounce()
    },
    async getData() {
      this.$loader.show()
      this.data = await ApiAnalytics.getAgentsIncome(this.filter, this.sort) ?? [];
      this.$emit('load')
      this.$loader.hide()
    },
    print() {
      window.print();
    },
  },
}
</script>
