<template>
  <div class="content content_full-width">
    <div class="page-head-card">
      <return-route class="no-print" route="analytics" title="Аналитика"/>
      <h1 class="dashboard-title">
        Созданные заявки
      </h1>
    </div>
    <div class="mt-4">
      <div class="flex items-center justify-end no-print">
        <yo-select :list="years" v-model="filter.year" @change="changeYear"/>
        <a class="btn ml-2" :href="excel"><i class="pi pi-download mr-2"></i>Excel</a>
        <button class="btn ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
      </div>
      <div class="flex items-center justify-end gap-1 mt-2 no-print">
        <button
          v-for="month in months"
          :key="month.id"
          class="btn btn-sm"
          :class="{'btn-primary': month.id === filter.month }"
          @click="changeMonth(month.id)"
        >
          {{ month.title }}
        </button>
      </div>
      <div v-if="isEmpty" class="alert alert-secondary  mt-4">
        За заданный период данные для отчета не найдены
      </div>
      <created-bids-table v-else :data="data" :from="from" :to="to"/>
    </div>
  </div>
</template>
<script>

import ReturnRoute from "@app/components/Basic/ReturnRoute.vue";
import {MonthsEnum} from "@/js/api/Enums/EnumList";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import moment from "moment";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import CreatedBidsTable from "@app/modules/Analytics/CreatedBids/CreatedBidsTable.vue";

export default {
  name: "CreatedBids",
  components: {CreatedBidsTable, YoSelect, ReturnRoute},
  data() {
    return {
      filter: {
        year: parseInt(moment().format('Y'), 10),
        month: parseInt(moment().format('M'), 10)
      },
      months: Object.values(MonthsEnum),
      years: [
        2020, 2021, 2022, 2023, 2024
      ],
      data: {
        items: [],
      },
    };
  },
  created() {
    if (localStorage.getItem('analytics.created-bids.filter')) {
      this.filter = JSON.parse(localStorage.getItem('analytics.created-bids.filter'));
    }
    this.getData();
  },
  computed: {
    isEmpty() {
      return this.data.items.length === 0;
    },
    excel() {
      return ApiAnalytics.getCreatedBidsReport(this.filter);
    },
    from() {
      return `${this.filter.year}-${this.filter.month}-01`;
    },
    to() {
      return moment(this.from).endOf('month').format('YYYY-MM-DD');
    },
  },
  methods: {
    async getData() {
      this.$loader.show();
      const response = await ApiAnalytics.getCreatedBids(this.filter);
      this.data = {...response};
      this.$loader.hide();
    },
    changeYear() {
      localStorage.setItem('analytics.created-bids.filter', JSON.stringify(this.filter));
      this.getData();
    },
    changeMonth(month) {
      this.filter = {
        ...this.filter,
        month
      };
      localStorage.setItem('analytics.created-bids.filter', JSON.stringify(this.filter));
      this.getData();
    },
    print() {
      window.print();
    },
  },
}
</script>

<style scoped lang="scss">
@media print {
  @page {
    size: landscape;
  }
}
</style>

