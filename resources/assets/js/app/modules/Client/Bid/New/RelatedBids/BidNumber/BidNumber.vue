<template>
  <div>
    <template v-if="shouldRenderBidLink">
      <router-link
        :to="{name: 'client-bid-index-new', params: {id: this.bid.id}}"
        class="bid-number"
        target="_blank"
      >
        {{ this.bid.numberRequest }}
      </router-link>
    </template>
    <template v-else>
      <span class="bid-number">{{ this.bid.numberRequest }}</span>
    </template>
    <span v-if="bid.isAutoOffer" v-tooltip="'Автопредложение'" class="badge">A</span>
  </div>
</template>
<script>
import {BidProcessingStatusEnum, BidStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "BidNumber",
  props: {
    bid: {
      required: true,
      type: Object,
    }
  },
  computed: {
    shouldRenderBidLink() {
      if (this.bid.isDetachedFromMultiBank) {
        return true;
      }
      if (!BidStatusEnum.from(this.bid.status).in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
        return true;
      }
      return !BidProcessingStatusEnum.from(this.bid.processingStatus)
        .in(BidProcessingStatusEnum.FILLING, BidProcessingStatusEnum.READY_FOR_SIGN);
    },
  }
}
</script>
<style scoped lang="scss">

a.bid-number {
  text-decoration: underline;
}

.bid-number {
  color: rgb(var(--color-gray-500));
}
</style>
