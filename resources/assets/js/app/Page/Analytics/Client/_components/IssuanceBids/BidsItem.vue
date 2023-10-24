<template>
  <div class="issuance-bid">
    <div class="issuance-head">
      <div class="issuance-title">
        Заявок
      </div>
      <div class="issuance-stat">
        <div>{{ statistics.count }}</div>
      </div>
    </div>
    <div class="issuance-bar">
      <base-bar :dataX="bids"/>
    </div>
  </div>
</template>

<script>
import BaseBar from "@app/components/Charts/BaseBar";

export default {
  name: "BidsItem",
  props: ['month', 'statistics', 'releasedChart'],
  components: {BaseBar},
  data() {
    return {
      bids: {}
    }
  },
  created() {
    let bids = this.releasedChart;
    this.bids = bids.map(item => {
      return item.count;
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
