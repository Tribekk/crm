<template>
  <div>
    <div class="flex items-center justify-end no-print">
      <date-awesome-range
        v-model="period"
        format="dd.mm.yy"
        placeholder="дд.мм.гггг"
        @input="selected"
      />
    </div>
  </div>
</template>

<script>

import moment from "moment/moment";
import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import DateAwesomeRange from "@/js/api/components/DateAwesomeRange.vue";

export default {
  name: "PeriodFilter",
  components: {DateAwesomeRange},
  data() {
    return {
      period: {
        from: moment(new Date()).add(-1, 'd').format('YYYY-MM-DD'),
        to: moment(new Date()).format('YYYY-MM-DD'),
        type: PeriodsEnum.TODAY.id,
      },
    };
  },
  async created() {
    this.loadFilter()
  },
  methods: {
    selected() {
      localStorage.setItem('analytics.filter.period', JSON.stringify(this.period));
      this.emit()
    },
    loadFilter() {
      const period = localStorage.getItem('analytics.filter.period')
        ? JSON.parse(localStorage.getItem('analytics.filter.period'))
        : this.period;
      this.period = {
        from: period.from ?? this.period.from,
        to: period.to ?? this.period.to,
        type: period.type ?? this.period.type,
      }
      this.emit()
    },
    emit() {
      this.$emit('change', {
        period: this.period
      })
    },
  },
}
</script>
