<template>
  <div>
    <div class="flex items-center">
      <h1 v-tooltip="{content:'Эффективность'}">Эффективность задач, поставленных ОП в ОА</h1>
      <a :href="excel" class="btn btn-sm ml-4"><i class="pi pi-download mr-2"></i>Excel</a>
      <button class="btn btn-sm ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
    </div>
    <div class="mt-4">
      <period-filter @change="filterChange"/>
      <div class="flex items-center mt-4 justify-space-between">
        <leader-filter @change="filterChange" class="mr-1"/>
      </div>
      <empty-result v-if="isEmpty"/>
      <task-efficiency-table v-else :from="from" :data="data" :to="to"/>
    </div>
  </div>
</template>

<script>

import YoSelect from "@/js/api/components/YoSelect.vue";
import moment from "moment";
import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import TaskEfficiencyTable from "@/js/analytics/modules/Index/TaskEfficiency/TaskEfficiencyTable.vue";
import DateAwesomeRange from "@/js/api/components/DateAwesomeRange.vue";
import _ from "lodash";
import RevenueTable from "@/js/analytics/modules/Financial/Revenue/RevenueTable.vue";
import PeriodFilter from "@/js/analytics/components/PeriodFilter.vue";
import EmptyResult from "@/js/analytics/components/EmptyResult.vue";
import LeaderFilter from "@/js/analytics/components/LeaderFilter.vue";

export default {
  name: "TaskEfficiency",
  components: {
    LeaderFilter,
    EmptyResult,
    PeriodFilter,
    TaskEfficiencyTable
  },
  data() {
    return {
      filter: {},
      data: {
        items: []
      },
      debounce: _.debounce(this.getData, 300, {trailing: true}),
    };
  },
  computed: {
    isEmpty() {
      return this.data.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getTaskEfficiencyReport(this.filter);
    },
    from() {
      return PeriodsEnum.from(this.filter.period.type).getFromAndToDate(this.filter.period.from, this.filter.period.to).from;
    },
    to() {
      return PeriodsEnum.from(this.filter.period.type).getFromAndToDate(this.filter.period.from, this.filter.period.to).to;
    },
  },
  methods: {
    filterChange(items) {
      const filter = {...this.filter, ...items}
      this.filter = {...filter}
      this.debounce()
    },
    async getData() {
      this.$loader.show()
      this.data = await ApiAnalytics.getTaskEfficiency(this.filter) ?? {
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
