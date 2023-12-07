<template>
  <div>
    <div v-if="isStatusReview" class="success-create text-center">
      <img src="@/images/illustrations/success-3d.png" class="success-image">
      <h2 class="font-medium text-2xl mt-6">
        Заявка отправлена на рассмотрение
      </h2>
    </div>
    <div v-else-if="isStatusDraft" class="success-create text-center">
      <img src="@/images/illustrations/bids.png" class="success-image">
      <h2 class="font-medium text-2xl mt-6">
        Заявка успешно создана! Заполните анкету, загрузите необходимые документы и отправьте её на рассмотрение
      </h2>
    </div>
    <div v-else class="success-create text-center">
      <img src="@/images/illustrations/start-lear.png" class="success-image">
    </div>
  </div>
</template>

<script>

import {BidStatusEnum} from "@/js/api/Enums/EnumList";
import {mapGetters} from "vuex";

export default {
  name: "Card",
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
    isStatusReview() {
      return this.bid.status === BidStatusEnum.STATUS_REVIEW.id
        || this.bid.status === BidStatusEnum.STATUS_PASSED_TO_BANK.id;
    },
    isStatusDraft() {
      return this.bid.status === BidStatusEnum.STATUS_DRAFT.id;
    },
  },
}
</script>

<style scoped lang="scss">
.success-create {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-top: 30px;

  .success-image {
    width: 200px;
  }
}
</style>
