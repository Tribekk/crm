<template>
  <div>
    <div class="flex items-center">
      <h1>Конверсия площадок</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>

    <div class="flex flex-wrap gap-2 mt-4">
      <platform-type-filter @change="filterChange" />
      <department-filter @change="filterChange" />
    </div>

    <div class="mt-6">
      <month-and-year-filter @change="filterChange"/>
      <empty-result v-if="isEmpty"/>
      <conversion-of-source-table v-else :data="data" :from="from" :to="to" :platformTypes="platformTypes"/>
    </div>
  </div>
</template>

<script>

import AdvertisingTrafficTable from "@/js/analytics/modules/Sales/AdvertisingTraffic/AdvertisingTrafficTable.vue";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import MonthAndYearFilter from "@/js/analytics/components/MonthAndYearFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import ConversionOfSourceTable from "@/js/analytics/modules/Sales/ConversionOfSource/ConversionOfSourceTable.vue";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";
import ProfileTypeFilter from "@/js/analytics/components/ProfileTypeFilter.vue";
import LeaderFilter from "@/js/analytics/components/LeaderFilter.vue";
import ManagerFilter from "@/js/analytics/components/ManagerFilter.vue";
import IssuedChannelFilter from "@/js/analytics/components/IssuedChannelFilter.vue";
import PlatformTypeFilter from "@/js/analytics/components/PlatformTypeFilter.vue";
import DepartmentFilter from "@/js/analytics/components/DepartmentFilter.vue";

export default {
  name: "ConversionOfSource",
  components: {
    DepartmentFilter,
    PlatformTypeFilter,
    IssuedChannelFilter,
    ManagerFilter,
    LeaderFilter,
    ProfileTypeFilter,
    PeriodFilter,
    ConversionOfSourceTable, MonthAndYearFilter, EmptyResult, AdvertisingTrafficTable},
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
      return ApiAnalytics.getConversionOfSourceReport(this.filter);
    },
    from() {
      return this.filter.period.from;
    },
    to() {
      return this.filter.period.to;
    },
    platformTypes() {
      return this.filter.platformTypes;
    },
  },
  methods: {
    filterChange(filter) {
      this.filter = {...this.filter, ...filter};
      this.getData()
    },
    async getData() {
      this.$loader.show()
      const response = await ApiAnalytics.getConversionOfSource(this.filter);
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
