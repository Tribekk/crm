<template>
  <div class="issuance-bid">
    <div class="issuance-head">
      <div class="issuance-title">
        КВ {{ month }}
      </div>
      <div class="issuance-stat">
        <div>{{ statistics.final_reward_percent }}%</div>
        <div>{{ statistics.total_final_reward }}</div>
      </div>
    </div>
    <div class="kv-bar">
      <base-bar :dataX="kv"/>
    </div>
  </div>
</template>

<script>
import BaseBar from "@app/components/Charts/BaseBar";

export default {
  name: "KvItem",
  props: ['month', 'statistics', 'releasedChart'],
  components: {BaseBar},
  data() {
    return {
      kv: {},
    }
  },
  updated() {
    let kv = this.releasedChart;
    this.kv = kv.map(item => {
      return item.comm;
    });
  },
  methods: {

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

  .kv-bar{
    width: 100%;
    height: 140px;
  }
}
</style>
