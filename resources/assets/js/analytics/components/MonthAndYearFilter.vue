<template>
  <div>
    <div class="flex items-center justify-end no-print">
      <yo-select v-model="filter.year" :list="years" @change="changeYear"/>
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
  </div>
</template>

<script>

import YoSelect from "@/js/api/components/YoSelect.vue";
import moment from "moment/moment";
import {MonthsEnum, PeriodsEnum} from "@/js/api/Enums/EnumList";
import CrmService from "@/js/api/CRM/CrmService";

export default {
  name: "MonthAndYearFilter",
  components: {YoSelect},
  data() {
    return {
      filter: {
        year: parseInt(moment().format('Y'), 10),
        month: parseInt(moment().format('M'), 10)
      },
      months: Object.values(MonthsEnum),
      years: [],
    };
  },
  async created() {
    await this.loadYears()
    this.loadFilter()
  },
  methods: {
    async loadYears() {
      CrmService.getDealYears().then(items => this.years = (items ?? []))
    },
    changeYear() {
      localStorage.setItem('analytics.filter.month-year', JSON.stringify(this.filter));
      this.change()
    },
    changeMonth(month) {
      this.filter = {...this.filter, month};
      localStorage.setItem('analytics.filter.month-year', JSON.stringify(this.filter));
      this.change()
    },
    loadFilter() {
      const filter = localStorage.getItem('analytics.filter.month-year')
        ? JSON.parse(localStorage.getItem('analytics.filter.month-year'))
        : this.filter;
      this.filter = {
        year: filter.year ?? this.filter.year,
        month: filter.month ?? this.filter.month,
      }
      this.change()
    },
    change() {
      const from = `${this.filter.year}-` + `0${this.filter.month}`.slice(-2) + '-01';
      this.$emit('change', {
        period: {
          from,
          to: moment(from).endOf('month').format('YYYY-MM-DD'),
          type: PeriodsEnum.CUSTOM.id,
        }
      })
    },
  },
}
</script>
