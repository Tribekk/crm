<template>
  <div
    class="intro-y col-span-12 sm:col-span-6 md:col-span-4 lg:col-span-4 xl:col-span-3 2xl:col-span-2 mt-4 sm:mt-0 mb-4"
  >
    <div class="box p-4">
      <div
        v-tooltip="tooltip"
        class="inline"
      >
        <input
          v-model="model"
          @change="e => $emit('change', e)"
          :value="bid.bankSlug"
          :disabled="isDisabled"
          type="checkbox"
          class="mb-3"
        >
      </div>
      <div class="bank-logo-block">
        <bank-full-logo :bank-slug="bid.bankSlug"/>
      </div>
      <div class="bid-number-block">
        {{ bid.numberRequest }}
      </div>
    </div>
  </div>
</template>

<script>
import BankFullLogo from "@app/components/svg/banks/BankFullLogo.vue";
import {BidProcessingStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "YofinBankBlock",
  components: {BankFullLogo},
  props: {
    value: {
      required: true,
      type: Array,
    },
    bid: {
      required: true,
      type: Object,
    },
  },
  computed: {
    model: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
      }
    },
    isDisabled() {
      return !BidProcessingStatusEnum.from(this.bid.processingStatus).equals(BidProcessingStatusEnum.READY_FOR_SIGN);
    },
    tooltip() {
      if (this.isDisabled) {
        return 'Не готово к подписанию';
      }
      return '';
    },
  },
}
</script>

<style lang="scss" scoped>
::v-deep .bank-logo-block {
  height: 50px;

  .bank-logo_full {
    width: 100%;
  }
}

.bid-number-block {
  text-align: center;
  margin-top: 1em;
}

.box {
  .bid-number-block {
    a {
      color: var(--color-black);
      cursor: pointer;

      &:hover {
        text-decoration: underline;
      }
    }
  }
}
</style>
