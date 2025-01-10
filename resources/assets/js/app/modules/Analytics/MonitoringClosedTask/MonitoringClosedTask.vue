<template>
  <div class="content content_full-width">
    <div class="page-head-card">
      <return-route class="no-print" route="analytics" title="Аналитика"/>
      <h1 class="dashboard-title">
        Контроль закрытых аналитиком задач
      </h1>
    </div>
    <div class="mt-4">
      <div class="flex items-center justify-end no-print">
        <a class="btn ml-2" :href="excel"><i class="pi pi-download mr-2"></i>Excel</a>
        <button class="btn ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
      </div>
      <div class="flex items-center justify-end gap-1 mt-2 no-print">
        <date-awesome-range
          @input="filterChange"
          v-model="filter.period"
          format="dd.mm.yy"
          placeholder="дд.мм.гггг"
          :disabled="loading"
        />
      </div>
      <div v-if="isEmpty" class="alert alert-secondary  mt-4">
        За заданный период данные для отчета не найдены
      </div>
      <monitoring-closed-task-table v-else :items="items" :from="from" :to="to"/>
    </div>
  </div>
</template>

<script>

import ReturnRoute from "@app/components/Basic/ReturnRoute.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import moment from "moment";
import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import MonitoringClosedTaskTable from "@app/modules/Analytics/MonitoringClosedTask/MonitoringClosedTaskTable.vue";
import DateAwesomeRange from "@app/components/_ui/DateAwesomeRange.vue";
import _ from "lodash";
import AdvertisingTrafficTable from "@app/modules/Analytics/AdvertisingTraffic/AdvertisingTrafficTable.vue";

export default {
  name: "MonitoringClosedTask",
  components: {
    AdvertisingTrafficTable,
    DateAwesomeRange,
    MonitoringClosedTaskTable,
    SmartFilter,
    YoSelect,
    ReturnRoute
  },
  data() {
    return {
      filter: {
        period: {
          from: moment(new Date()).add(-1, 'd').format('YYYY-MM-DD'),
          to: moment(new Date()).format('YYYY-MM-DD'),
          type: PeriodsEnum.TODAY.id,
        },
      },
      loading: false,
      items: [],
      debounce: _.debounce(this.getData, 300, {trailing: true}),
    };
  },
  created() {
    if (localStorage.getItem('analytics.filter')) {
      this.filter = {
        ...this.filter,
        ...JSON.parse(localStorage.getItem('analytics.filter'))
      };
    }
    this.getData();
  },
  computed: {
    isEmpty() {
      return this.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getMonitoringClosedTaskReport(this.filter);
    },
    from() {
      return PeriodsEnum.from(this.filter.period.type).getFromAndToDate(this.filter.period.from, this.filter.period.to).from;
    },
    to() {
      return PeriodsEnum.from(this.filter.period.type).getFromAndToDate(this.filter.period.from, this.filter.period.to).to;
    },
  },
  methods: {
    async getData() {
      this.loading = true;
      this.$loader.show();
      this.items = await ApiAnalytics.getMonitoringClosedTask(this.filter) ?? [];
      this.$loader.hide();
      this.loading = false;
    },
    filterChange() {
      localStorage.setItem('analytics.filter', JSON.stringify(this.filter));
      this.debounce();
    },
    print() {
      window.print();
    },
  },
}
</script>
