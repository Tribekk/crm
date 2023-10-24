import {format, subMonths} from "date-fns";
import {ru} from "date-fns/locale";

export default {
  data() {
    return {
      dates: null,
    };
  },
  methods: {
    updatePeriod(date) {
      this.activePeriod = date
      this.$emit('updatePeriod', date)
    },
    getMonthName(date) {
      return format(date, 'LLLL', {locale: ru})
    },
  },
  created() {
    this.dates = [
      new Date(),
      subMonths(new Date(), 1),
      subMonths(new Date(), 2),
    ];
  }

}
