<template>
  <div>
    <div
      v-if="shouldRenderOffers"
      class="mt-8 md:mb-32"
    >
      <div class="grid grid-cols-12 xl:grid-cols-12 2xl:grid-cols-10 gap-4">
        <template v-for="offer in offersUnfiltered">
          <div
            class="intro-y col-span-12 sm:col-span-6 md:col-span-4 lg:col-span-4 xl:col-span-3 2xl:col-span-2 mt-4 sm:mt-0 mb-4"
            :key="`offer-${offer.bankSlug}`"
          >
            <template v-if="isCorporateCredit">
              <bid-single-corporate-credit-result-item
                @showError="showError"
                :bid-id="bid.id"
                :offer="offer"
              />
            </template>
            <template v-else>
              <bid-single-result-item
                @showError="showError"
                @reUpload="reUpload"
                :bidId="bid.id"
                :contract-type="bid.contractType"
                :offer="offer"
              />
            </template>
          </div>
        </template>
        <template
          v-for="offer in bid.abandoned"
          class="mt-5"
        >
          <div
            class="intro-y col-span-12 sm:col-span-6 md:col-span-4 lg:col-span-4 xl:col-span-3 2xl:col-span-2 mt-4 sm:mt-0"
            :key="`offer-${offer.bankSlug}`"
            :class="{ 'offer-rotate': offer.offerRotate }"
          >
            <bid-single-result-item
              @showError="showError"
              @selectAbandoned="selectAbandoned"
              @selectOffer="selectOffer(selectedBank, abandoned)"
              @reUpload="reUpload"
              :abandoned="true"
              :bidId="bid.id"
              :contract-type="bid.contractType"
              :offer="offer"
              :restrictions="getMultiBankSelectionRestrictions(offer)"
            />
          </div>
        </template>
      </div>
    </div>
  </div>
</template>

<script>
import BidSingleResultItem from "./BidSingleResultItem.vue";
import { ContractTypesEnum } from "@/js/api/Enums/ContractTypesEnum";
import BidSingleCorporateCreditResultItem from "./BidSingleCorporateCreditResultItem.vue";
import _ from 'lodash';
import {mapGetters} from "vuex";

export default {
  name: "BidSingleCreationResult",
  components: {
    BidSingleCorporateCreditResultItem,
    BidSingleResultItem
  },
  props: {
    bid: {
      type: Object
    },
    rate: {
      type: Object
    },
    showError: {
      type: Function
    }
  },
  data() {
    return {
      isShowMessage: false,
      enum: ContractTypesEnum,
    };
  },
  computed: {
    ...mapGetters({
      selectedBanks: 'continueCreate/selectedBanks',
    }),
    /*
     Проверка на одобрение заявки от банков при подаче
    */
    banksDeclined() {
      const declined = [];
      const loading = [];

      this.bid.offers.forEach(offer => {
        loading.push(offer.loading);
      });

      if (!loading.includes(true)) {
        this.bid.offers.forEach(offer => {
          if (
            offer.response &&
            offer.response.commission &&
            Object.keys(offer.response.commission).length !== 0
          ) {
            declined.push(true);
          }
        });

        if (declined.includes(true)) {
          return this.isShowMessage;
        } else {
          return !this.isShowMessage;
        }
      }
      return this.isShowMessage;
    },

    /*
      Список доступных предложений (без фильтрации)
     */
    offersUnfiltered() {
      return this.bid.offers || [];
    },

    /**
     * Заявка по продукту "Корпоративный кредит"
     * @returns {boolean}
     */
    isCorporateCredit() {
      return this.bid.contractType === ContractTypesEnum.CORPORATE_CREDIT.id
    },

    approvedOffersList() {
      return this.offersUnfiltered.filter(offer => {
        return !_.isEmpty(offer.response?.commission);
      });
    },

    approvedOffersAmount() {
      return this.approvedOffersList.length;
    },

    abandonedBanksPlainList() {
      return this.bid.abandoned.map(bank => bank.bankSlug);
    },

    shouldRenderOffers() {
      return !_.isEmpty(this.bid.offers) || !_.isEmpty(this.bid.abandoned);
    },

  },
  methods: {
    selectAbandoned(selectAbandoned) {
      this.$emit("selectAbandoned", selectAbandoned);
    },
    selectOffer(selectedBank, abandoned) {
      this.$emit("selectOffer", selectedBank, abandoned);
    },
    reUpload({bidId, bankSlug}) {
      this.$emit("reUpload", {bidId, bankSlug});
    },

    selectMultiBankApprovedBanks() {
      const filter = offer => {
        return offer.multiFilingMode;
      }
      const list = this.approvedOffersList
        .filter(filter)
        .map(offer => offer.bankSlug)
      this.$store.commit('continueCreate/updateSelectedBanks', list);
    },

    getMultiBankSelectionRestrictions(offer) {
      // Допускается только выбор одного альтернативного банка, для остальных делаем checkbox disabled
      if (this.selectedBanks.includes(offer.bankSlug)) {
        return [];
      }
      if (_.intersection(this.selectedBanks, this.abandonedBanksPlainList).length !== 0) {
        return ['В рамках мульти подачи можно выбрать только 1 альтернативный банк'];
      }
      return [];
    },

  },

  watch: {
    approvedOffersAmount() {
      this.selectMultiBankApprovedBanks();
    },
  },

  beforeDestroy() {
    this.$store.commit('continueCreate/updateSelectedBanks', []);
  },

};
</script>

<style lang="scss">


</style>
