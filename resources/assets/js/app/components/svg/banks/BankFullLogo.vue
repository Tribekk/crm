<template>
  <img
    v-if="bankSlug"
    v-bind="attributes"
    :src="'/img/banks/'+getPathByBankSlug+'.svg'"
    class="max-w-full"
  />

  <svg-info v-else/>
</template>

<script>
import SvgInfo from "@app/components/svg/SvgInfo.vue";
import {getBankBySlug} from "@/js/api/Enums/BankSlugEnum";

export default {
  name: 'BankFullLogo',
  components: {SvgInfo},
  props: {
    bankSlug: {
      required: true,
      type: String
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
<style>
</style>
