<template>
  <div class="mt-6 box" v-if="showBlock">
    <div class="p-5">
      <div class="text-lg">
        Доставка гарантии
      </div>
    </div>
    <div class="p-5">
      <div v-if="deliveryRequested" class="alert alert-success">
        Заявка на отправку оригинала БГ принята
      </div>

      <div v-else-if="deliveryStatusSent" class="alert alert-success">
        Оригинал БГ отправлен
        <span v-if="delivery.sent_at">{{ delivery.sent_at }}</span>
      </div>

    </div>
  </div>
</template>

<script>
import {DeliveryStatusEnum} from "@/js/api/Enums/EnumList";
import {mapGetters} from "vuex";

export default {
  name: "QiwiDeliveryBlock",
  computed: {
    ...mapGetters({
      delivery: 'bid/delivery',
    }),
    deliveryRequested() {
      return DeliveryStatusEnum.from(this.delivery.status)
        .equals(DeliveryStatusEnum.REQUESTED);
    },
    deliveryStatusSent() {
      return DeliveryStatusEnum.from(this.delivery.status)
        .equals(DeliveryStatusEnum.SENT);
    },
    showBlock() {
      return this.deliveryRequested || this.deliveryStatusSent;
    }
  }
}
</script>

<style scoped>

</style>
