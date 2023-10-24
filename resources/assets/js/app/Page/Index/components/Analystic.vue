<template>
  <div class="analytic-wrapper">
    <div class="analytic">
      <div class="analytic_header">
        <span class="analytic_title ">Выдано заявок за {{ bidsReleasedMonth.month }}</span>
      </div>
      <div class="analytic_body">
        <span class="analytic_body_title">  {{ bidsReleasedMonth.releasedCount }}</span>
        <span class="analytic_body_sum">  {{ bidsReleasedMonth.totalExecSum  | priceFormat }} ₽</span>
      </div>
      <div class="analytic_footer"></div>
    </div>
    <div class="analytic ">
      <div class="analytic_header">
        <span class="analytic_title ">КВ за {{ bidsReleasedMonth.month }}</span>
      </div>
      <div class="analytic_body">
        <span class="analytic_body_sum"> {{ bidsReleasedMonth.totalFinalReward | priceFormat }} ₽</span>
      </div>
      <div class="analytic_footer"></div>
    </div>
  </div>
</template>

<script>
import ApiAdminStatisticsService from "@/js/api/StatisticsService";
import {priceFilter} from "@app/util/filters";

export default {
  name: "Analytic",
  components: {},
  data() {
    return {
      bidsReleasedMonth: {},
    }
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
  },
  created() {
    this.loadBidsReleasedMonth();
  },
  methods: {
    async loadBidsReleasedMonth() {
      this.bidsReleasedMonth = await ApiAdminStatisticsService.bidsReleasedMonth();
    },
  }
}
</script>

<style scoped lang="scss">
.analytic {
  &_header {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  &_title {
    font-weight: 500;
    font-size: 18px;
    color: #07070A;
  }

  &_body {
    color: #07070A;
    display: flex;
    justify-content: space-between;
    align-items: center;

    &_title {
      font-style: normal;
      font-weight: normal;
      font-size: 32px;
      line-height: 140%;
    }

    &_sum {
      font-style: normal;
      font-weight: normal;
      font-size: 24px;
      line-height: 140%;
      color: #07070A;
    }
  }

  &_footer {
    margin: 20px 0;
    height: 1px;
    background: #D6D9DC;
  }
}

.dark {
  .analytic_title{
    color: rgb(var(--color-darkmode-400));
  }
  .analytic_body{
    color: rgb(var(--color-darkmode-200));
  }
  .analytic_body_sum{
    color: rgb(var(--color-darkmode-300));
  }
}
</style>
