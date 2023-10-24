<template>
  <div>
    <div class="grid grid-cols-12 gap-x-5">
      <div class="col-span-12 sm:col-span-4 lg:col-span-3">
        <div class="form-group">
          <date-picker-facade v-model="filter.dateFrom" format="DD.MM.YYYY" placeholder="от"/>
        </div>
      </div>
      <div class="col-span-12 sm:col-span-4 lg:col-span-3">
        <div class="form-group">
          <date-picker-facade v-model="filter.dateTo" format="DD.MM.YYYY" placeholder="до"/>
        </div>
      </div>
    </div>

    <div class="mt-14 mb-3 grid grid-cols-12 gap-10 intro-y">
      <div class="col-span-12">
        <banks-group-by-status
          :statistic="banksGroupByStatus"
        />
      </div>
    </div>
  </div>
</template>

<script>
import BanksGroupByStatus from "@app/components/Business/Statistic/BanksGroupByStatus.vue";
import StatisticsService from "@/js/api/StatisticsService";
import { format } from "date-fns";
import DatePickerFacade from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";

export default {
  name: "ClientAnalyticByBank",
  components: {
    DatePickerFacade,
    BanksGroupByStatus
  },
  data() {
    return {
      banksGroupByStatus: null,
      filter: {
        dateFrom: '2021-01-01',
        dateTo: format(new Date(), 'yyyy-MM-dd'),
      },
    }
  },
  async created() {
    this.loadStat();
  },
  methods: {
    async loadStat() {
      this.loadBanksGroupByStatus();
    },
    async loadBanksGroupByStatus() {
      StatisticsService.getBanksGroupByStatus(this.filter)
        .then(response => {
          this.banksGroupByStatus = response.result
        })
    },
  },
  watch: {
    filter: {
      deep: true,
      handler() {
        this.loadStat()
      }
    }
  }
}
</script>

<style scoped>

</style>
