<template>
  <div>

  </div>
</template>
<script>

import {numberFilter, priceFilter} from "@app/util/filters";
import _ from "lodash";
import ApiAnalytics from "@/js/api/Analytics/Analytics";

export default {
  name: "StatisticsActiveStatuses",
  filters: {
    priceFilter,
    numberFilter
  },
  props: {
    filter: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      data: [],
      debounce: _.debounce(this.getStatistics, 300, {trailing: true}),
    }
  },
  mounted() {
    this.debounce();
  },
  methods: {
    async refresh() {
      this.debounce();
    },
    async getStatistics() {
      this.data = await ApiAnalytics.getStatistics(this.filter);
    },
    // getRouteLink(query = {}) {
    //   const period = PeriodsEnum.from(this.filter.period.type);
    //   query = {
    //     ...query,
    //     ...period.getFromAndToDate(this.filter.period.from, this.filter.period.to)
    //   };
    //   if ((this.filter.managers.selected?.length ?? 0) !== 0) {
    //     query.managers = this.filter.managers.selected.join();
    //   }
    //   return {name: 'crm-deals', query};
    // },
  },
}
</script>

<style scoped lang="scss">
.stat-container {
  overflow-y: auto;

  .stat-item {
    max-width: 150px;
    min-width: 150px;
  }
}
</style>
