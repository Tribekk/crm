<template>
  <img
    v-if="bankSlug"
    :src="'/img/banks/'+getPathByBankSlug+'.icon.svg'"
    alt=""
    v-bind="attributes"
  />
  <i v-else class="pi pi-info" />
</template>

<script>
import {getBankBySlug} from "@/js/api/Enums/BankSlugEnum";

export default {
  name: 'BankLogo',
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
      if (!this.width && !this.height) {
        attributes.width = this.defaultWidth;
        attributes.height = this.defaultHeight;

        return attributes;
      }
      if (this.width) {
        attributes.width = this.width;
      }
      if (this.height) {
        attributes.height = this.height;
      }
      return attributes;
    },
  },
  data() {
    return {
      defaultWidth: 24,
      defaultHeight: 24,
    }
  },
};
</script>
<style>
</style>
