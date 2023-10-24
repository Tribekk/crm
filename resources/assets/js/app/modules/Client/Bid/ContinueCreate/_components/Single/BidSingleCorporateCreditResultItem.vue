<template>
  <div
    :class="{
      '__no-offer': bankDeclined,
    }"
    :key="offer.bankSlug"
    class="bank-offer-item main-offer"
  >
    <div class="bank-head">
      <div class="bank-logo">
        <svg-full-bank-slug :bank-slug="offer.bankSlug"/>
      </div>
    </div>
    <loader v-if="isLoading" :background-theme="'_background_none'"/>
    <div v-else class="commission-wrapper">
      <template v-if="!bankDeclined">
        <div class="commission-head">
          <template class="commission-value"></template>
          <div class="commission-title"></div>
        </div>
        <div class="row">
          <div class="col-12 corporate-desc">
            Банк готов рассмотреть заявку на индивидуальных условиях
          </div>
        </div>
        <div class="flex justify-content-center "></div>
        <div v-if="isAutoOffer" class="auto-offer">
          Автопредложение
          <svg-check-circle/>
        </div>
        <div class="col-12 text-center mt-3">
          <button
            @click="selectOffer(offer.bankSlug)"
            class="btn  _outline-secondary _rounded _sm"
          >
            Выбрать
          </button>
        </div>
        <div class="col-12 text-center mt-3">
          <a
            v-if="$store.getters.mobileMode"
            :href="'/bids/' + bidId + `/go-to-browser?bank=${offer.bankSlug}`"
            class="btn  _outline-secondary _rounded _sm"
          >
            Перейти в браузер
          </a>
        </div>
      </template>
      <template v-else>
        <template v-if="!hasErrors && !isLoading">
          <div class="commission-head">
            <div class="commission-value">
              Отказ
            </div>
          </div>
          <div class="declined-description">
            В данный момент, банк не смог рассмотреть заявку.
          </div>
        </template>
        <template v-if="hasErrors">
          <div class="commission-head">
            <div class="commission-value">
              Отказ
            </div>
          </div>
          <div class="declined-description">
            В данный момент, банк не готов рассмотреть заявку.
          </div>
          <div
            v-if="offer.response.code !== 500"
            class="text-center mt-2"
          >
            <button
              @click="$emit('showError', offer.response.messages)"
              class="btn  _outline-danger _rounded _sm"
            >
              Причины
            </button>
          </div>
        </template>
      </template>
    </div>
  </div>
</template>

<script>
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import SvgCheckCircle from "@app/components/svg/SvgCheckCircle.vue";
import SvgFullBankSlug from "@app/components/svg/banks/BankFullLogo.vue";
import {priceFilter} from "@app/util/filters";
import { getBankName} from "@/js/api/Enums/BankSlugEnum";
import {getContractTypeFullName} from "@/js/api/Enums/ContractTypesEnum";
import {getBgTypeName} from "@/js/api/Enums/BgTypesEnum";
import ApiBidService from "@/js/api/BidService";

export default {
  name: "BidSingleCorporateCreditResultItem",
  props: {
    bidId: {
      type: String
    },
    contractType: {
      type: Number,
    },
    offer: {
      type: Object
    },
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v);
    }
  },
  components: {Loader, SvgCheckCircle, SvgFullBankSlug},
  computed: {
    bankDeclined() {
      return this.offer.response && Object.values(this.offer.response?.messages || {}).length > 0;
    },
    hasErrors() {
      return this.offer.response.messages
        && Object.values(this.offer.response.messages).length > 0
    },
    isLoading() {
      return this.offer.loading;
    },
    isAutoOffer() {
      return this.offer.response?.autoOffer;
    },
  },
  methods: {
    getBankName,
    getContractTypeFullName,
    getBgTypeName,

    async selectOffer(selectedBank) {
      if (this.bankDeclined) {
        return;
      }
      this.$loader.show();
      const data = await ApiBidService.selectOffer(this.bidId, {
        bankSlug: selectedBank,
      });
      if (data) {
        this.$loader.hide();
        this.$router.push({name: "bid-view", params: {id: this.bidId}});
      }
    }
  }
};
</script>

<style lang="scss" scoped>

</style>
