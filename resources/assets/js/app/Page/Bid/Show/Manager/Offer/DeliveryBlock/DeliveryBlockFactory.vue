<template>
  <component
    v-if="currentComponent"
    :is="currentComponent"
  />
</template>

<script>
import {BankSlugsEnum} from "@/js/api/Enums/BankSlugEnum";

const YorobotDeliveryBlock = () => import('./DeliveryBlock.vue');
const QiwiDeliveryBlock = () => import('./QiwiDeliveryBlock.vue');
const ElfinDeliveryBlock = () => import('./ElfinDeliveryBlock.vue');

export default {
  name: "DeliveryBlockFactory",
  props: {
    bankSlug: {
      required: true,
      type: String
    }
  },
  computed: {
    currentComponent() {
      switch (this.bankSlug) {
        case BankSlugsEnum.BANK_QIWI.slug:
          return QiwiDeliveryBlock;
        case BankSlugsEnum.BANK_MKB_INTEGRATION.slug:
          return ElfinDeliveryBlock;
        default:
          return YorobotDeliveryBlock;
      }
    }
  },
}
</script>

<style scoped>

</style>
