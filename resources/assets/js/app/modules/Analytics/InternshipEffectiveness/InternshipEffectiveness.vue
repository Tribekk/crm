<template>
  <div class="content content_full-width">
    <div class="page-head-card">
      <return-route class="no-print" route="analytics" title="Аналитика"/>
      <h1 class="dashboard-title">
        Эффективность стажировки
      </h1>
    </div>
    <div class="mt-4">
      <div class="flex items-center justify-end no-print">
        <yo-select v-model="filter.year" :list="years" @change="changeYear"/>
        <a :href="excel" class="btn ml-2"><i class="pi pi-download mr-2"></i>Excel</a>
        <button class="btn ml-2" @click="print"><i class="pi pi-print mr-2"></i>Печать</button>
      </div>
      <div class="flex items-center justify-end gap-1 mt-2 no-print">
        <button
          v-for="month in months"
          :key="month.id"
          :class="{'btn-primary': month.id === filter.month }"
          class="btn btn-sm"
          @click="changeMonth(month.id)"
        >
          {{ month.title }}
        </button>
      </div>
      <div v-if="isEmpty" class="alert alert-secondary  mt-4">
        За заданный период данные для отчета не найдены
      </div>
      <internship-effectiveness-table v-else :from="from" :managers="managers" :periods="periods" :to="to"/>
    </div>
  </div>
</template>

<script>

import ReturnRoute from "@app/components/Basic/ReturnRoute.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import moment from "moment";
import {MonthsEnum} from "@/js/api/Enums/EnumList";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import {mapActions, mapGetters} from "vuex";
import InternshipEffectivenessTable
  from "@app/modules/Analytics/InternshipEffectiveness/InternshipEffectivenessTable.vue";

export default {
  name: "InternshipEffectiveness",
  components: {InternshipEffectivenessTable, SmartFilter, YoSelect, ReturnRoute},
  data() {
    return {
      filter: {
        year: parseInt(moment().format('Y'), 10),
        month: parseInt(moment().format('M'), 10)
      },
      months: Object.values(MonthsEnum),
      loading: false,
      managers: [],
      periods: [],
    };
  },
  created() {
    this.loadDealYears();
    if (localStorage.getItem('analytics.filter')) {
      this.filter = JSON.parse(localStorage.getItem('analytics.filter'));
    }
    this.getData();
  },
  computed: {
    ...mapGetters({
      years: 'common/dealYears',
    }),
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
    ...mapActions({
      loadDealYears: 'common/loadDealYears',
    }),
    async getData() {
      this.loading = true;
      this.$loader.show();
      const result = await ApiAnalytics.getInternshipEffectiveness(this.filter) ?? [];
      this.managers = result.managers ?? [];
      this.periods = result.periods ?? [];
      this.$loader.hide();
      this.loading = false;
    },
    changeYear() {
      localStorage.setItem('analytics.filter', JSON.stringify(this.filter));
      this.getData();
    },
    changeMonth(month) {
      this.filter = {
        ...this.filter,
        month
      };
      localStorage.setItem('analytics.filter', JSON.stringify(this.filter));
      this.getData();
    },
    print() {
      window.print();
    },
  },
}
</script>
