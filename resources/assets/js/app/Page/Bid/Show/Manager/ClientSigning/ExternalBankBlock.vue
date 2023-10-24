<template>
  <div
    class="intro-y col-span-12 sm:col-span-6 md:col-span-4 lg:col-span-4 xl:col-span-3 2xl:col-span-2 mt-4 sm:mt-0 mb-4"
  >
    <div class="box p-4">
      <div class="bank-logo-block">
        <bank-full-logo :bank-slug="bid.bankSlug"/>
      </div>
      <div class="bid-number-block">
        {{ bid.numberRequest }}
      </div>
      <div>
        <yo-button
          @click="copyLinkToClipboard"
          label="Скопировать ссылку"
          class-list="btn btn-primary w-100 mt-5"
        />
      </div>
    </div>
  </div>
</template>

<script>
import BankFullLogo from "@app/components/svg/banks/BankFullLogo.vue";
import YoButton from "@app/components/_ui/YoButton.vue";

export default {
  name: "ExternalBankBlock",
  components: {YoButton, BankFullLogo},
  props: {
    bid: {
      required: true,
      type: Object,
    },
  },
  methods: {
    copyLinkToClipboard() {
      this.$clipboard(this.bid.signingInfo.link);
      this.$toast.success('Ссылка скопирована в буфер обмена');
    }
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
