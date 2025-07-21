<template>
  <div>
    <div class="flex items-center justify-end no-print">
      <yo-select v-model="filter.year" :list="years" @change="changeYear" />
    </div>
    <div class="flex items-center justify-end flex-wrap gap-1 mt-2 no-print">
      <button
        v-for="month in months"
        :key="month.id"
        @click="changeMonth(month.id)"
        :class="[
          'btn',
          'btn-nude',
          { 'btn-nude-active': month.id === filter.month }
        ]"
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
import {objectStorage, remember} from "@/js/api/utils/storage";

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
      remember('analytics.filter.month-year', this.filter)
      this.change()
    },
    changeMonth(month) {
      this.filter = {...this.filter, month};
      remember('analytics.filter.month-year', this.filter)
      this.change()
    },
    loadFilter() {
      const filter = objectStorage('analytics.filter.month-year', this.filter)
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

<style lang="scss" scoped>
.btn-nude {
  padding: 0.25rem 0.75rem;
  border-radius: 8px;
  font-size: 0.875rem;
  font-weight: 600;
  color: #999;
  background-color: #fdfdfd;
  border: 1px solid #ccc;
  transition: all 0.2s ease;
  cursor: pointer;
}
.btn-nude:hover {
  background-color: rgba(0, 0, 0, 0.03);
}
.btn-nude-active {
  background-color: #dff3e3;
  color: #1a1a1a;
  border-color: #bfe3cd;
}
</style>
