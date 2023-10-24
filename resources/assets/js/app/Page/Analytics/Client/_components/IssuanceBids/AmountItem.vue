<template>
  <div class="issuance-bid">
    <div class="issuance-head">
      <div class="issuance-title">
        Сумма
      </div>
      <div class="issuance-stat">
        <div>{{ statistics.exec_sum }} ₽</div>
      </div>
    </div>
    <div class="issuance-bar">
      <base-bar :dataX="amount"/>
    </div>
  </div>
</template>

<script>


import BaseBar from "@app/components/Charts/BaseBar";
export default {
  name: "AmountItem",
  props: ['month', 'statistics', 'releasedChart'],
  components: {BaseBar},
  data() {
    return {
      amount: {}
    }
  },
  created() {
    let amount = this.releasedChart;
    this.amount = amount.map(item => {
      return item.amount;
    });
  }
}
</script>

<style lang="scss" scoped>
.issuance-bid {
  width: 100%;
  padding-bottom: 40px;
  border-bottom: 1px solid var(--color-gray-100);

  &:not(:last-child){
    margin-right: 20px;
  }

  .issuance-head {
    margin-bottom: 20px;

    .issuance-title {
      font-size: 18px;
      font-weight: 500;
    }

    .issuance-stat {
      display: flex;
      justify-content: space-between;
      font-size: 24px;
      font-weight: 500;
    }
  }

  .issuance-bar{
    width: 100%;
    height: 140px;
  }
}
</style>
