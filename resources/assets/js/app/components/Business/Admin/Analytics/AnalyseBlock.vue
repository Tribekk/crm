<template>
  <div class="analyse_block">
    <div class="index-block-title">
      Анализ заявок
    </div>

    <div class="widget_block">
      <div class="widget-list __space-between">
        <div class="widget-item __small">
          <div class="widget-value">
            {{ bidsReleasedMonth.totalFinalReward | priceFormat }} ₽
          </div>
          <div class="widget-title">
            КВ за {{ bidsReleasedMonth.month }}
          </div>
        </div>
        <div class="widget-item __small">
          <div class="widget-value">
            {{ bidsReleasedMonth.releasedCount }}
          </div>
          <div class="widget-title">
            Кол-во выданных
          </div>
        </div>
      </div>
    </div>
    <div v-if="bidsReleasedMonth.items && bidsReleasedMonth.items.length > 0" >
      <template
        v-for="bid in bidsReleasedMonth.items"
      >
        <released-bid-item
          :key="bid.id"
          :bid="bid"
        />
      </template>

    </div>
    <div v-else class="index-bids-not-found">
      Нет выданных заявок
    </div>
  </div>
</template>

<script>
import ApiAdminStatisticsService from "@/js/api/StatisticsService";
import { priceFilter } from "@app/util/filters";
import ReleasedBidItem from "@app/components/Business/Agent/Analytics/ReleasedBidItem.vue";

export default {
  name: "AnalyseBlock",
  components: {ReleasedBidItem},
  data() {
    return {
      bidsReleasedMonth: {},
    }
  },
  props: ['userId', 'agentEntity'],
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
  },
  created() {
    this.loadBidsReleasedMonth()
  },
  methods: {
    async loadBidsReleasedMonth() {
      this.bidsReleasedMonth = await ApiAdminStatisticsService.bidsReleasedMonth(this.userId);
    },
  }
}
</script>

<style lang="scss">

.index-bids-not-found {
  text-align: center;
  color: var(--color-gray-500);

  border-radius: 6px;
  padding: 10px;
}

.index-block-title {
  padding: 10px;
  font-size: 20px;
  font-weight: 600;
  color: var(--color-gray-800);
}

</style>
