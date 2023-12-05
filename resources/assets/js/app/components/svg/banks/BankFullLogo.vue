<template>
  <img
      v-if="bankSlug && white"
      v-bind="attributes"
      :src="'/img/banks/'+getPathByBankSlug+'.white.svg'"
      class="max-w-full white"
  />
  <img
      v-else-if="bankSlug"
      v-bind="attributes"
      :src="'/img/banks/'+getPathByBankSlug+'.svg'"
      class="max-w-full white"
  />

  <svg-info v-else/>
</template>

<script>
import { getBankBySlug } from "@/js/api/Enums/BankSlugEnum";
import SvgInfo from "@app/components/svg/SvgInfo.vue";

export default {
  name: 'BankFullLogo',
  components: {SvgInfo},
  props: {
    bankSlug: {
      required: true,
      type: String
    },
    white: {
      required: false,
    },
    width: {
      required: false,
    },
    height: {
      required: false,
    },
  },
  computed: {
    getPathByBankSlug() {
      return getBankBySlug(this.bankSlug).logoslug
    },
    attributes() {
      const attributes = {};
      if (this.width) {
        attributes.width = this.width;
      }
      if (this.height) {
        attributes.height = this.height;
      }
      return attributes;
    },
  }
};
</script>
<style lang="scss">
</style>
