<template>
  <div
    :class="{
      '__no-offer': !hasValidOffer,
    }"
    class="box bid-card relative flex flex-col"
  >
    <div class="flex p-4 items-center">
      <span
        v-tooltip="{content: multiBankCheckboxTooltip, html: true}"
      >
        <input
          v-model="selectedBanks"
          :value="offer.bankSlug"
          :disabled="isMultiBankCheckboxDisabled"
          type="checkbox"
        >
      </span>
      <div class="bank-logo w-100 h-16 ml-6 flex">
        <svg-full-bank-slug :bank-slug="offer.bankSlug || offer"/>
      </div>
    </div>

    <div
      v-if="offer.loading"
      class="flex-1 mx-4 py-4 px-8 text-center box-bid-info dark:bg flex flex-col items-center justify-center text-gray-600"
    >
      Проводится анализ, ждём ответа от банка...
      <div class="mt-3 h-8 w-8 relative">
        <loader :background="false" :backgroundTheme="'_background_none'"/>
      </div>
    </div>
    <div v-else class="mb-4">
      <template v-if="!abandoned">
        <template v-if="hasScoringErrors">
          <div class="flex flex-col">
            <div
              class="box border-0 mx-7 bg-bid-card bid-card_data p-4 flex flex-col items-center justify-center flex-1"
            >
              <div class="text-center">
                <div class="font-light">В данный момент банк не готов рассмотреть заявку.</div>
                <div class="text-center mt-2">
                  <button
                    @click="$emit('showError', offer.response.messages)"
                    class="btn btn-outline-danger"
                  >
                    Узнать причины
                  </button>
                </div>
              </div>
            </div>
          </div>
        </template>
        <template v-else-if="hasValidOffer">
          <div class="flex flex-col">
            <div
              v-if="hasCalculatedCommission"
              class="flex flex-col bid-card_data"
            >
              <div v-if="offer.response.commission.basicTariffValue < 100" class="netto-bank">
                {{ commissionTitle }}
                {{ getOfferRatePercent(offer) | priceFormat }}
              </div>

              <div class="box __no-shadow border-0 mx-7 bg-bid-card px-4 py-2 flex-col justify-center flex-1">
                <div
                  v-if="getBruttoBank(offer) && getBruttoBank(offer) < 100"
                  class="flex items-center"
                >
                  <div
                      class="text-base font-light text-gray-500 mr-auto"
                      v-if="isMinTariffType(offer)"
                  >Брутто, от</div>
                  <div
                      class="text-base font-light text-gray-500 mr-auto"
                      v-else
                  >Брутто</div>

                  <div class="font-bold">{{ getBruttoBank(offer) | priceFormat }} %</div>
                </div>
                <div class="flex items-center">
                  <div class="text-base font-light text-gray-500 mr-auto">Комиссия</div>
                  <div class="font-bold">

                    <template v-if="offer.response.commission.commissionType === 'from'">
                      от
                    </template>
                    <template v-if="offer.response.commission.desiredCommission"
                    >
                      {{ offer.response.commission.desiredCommission | priceFormat }} ₽
                    </template>
                    <template v-else>
                      {{ offer.response.commission.basicCommission | priceFormat }} ₽
                    </template>
                  </div>
                </div>

              </div>

              <div
                v-if="
              $store.getters['user/isAgent'] ||
              $store.getters['user/isAdmin'] ||
              $store.getters['user/subAgent/hasRewardEdit'] ||
              $store.getters['user/subAgent/ratesEnabled']
            "
                class="box __no-shadow border-0 mt-4 mx-7 bg-bid-card px-4 py-2 flex-col justify-center flex-1"
              >
                <div class="flex items-center">
                  <div class="text-base font-light text-gray-500 mr-auto">КВ, %</div>
                  <div
                    class="font-bold flex items-center"
                    v-tooltip="showCommissionFooter?'от комиссии за выдачу':''"
                  >
                    <svg-info
                      v-if="showCommissionFooter"
                      class="lucide w-4 h-4 mr-2"
                    />
                    {{ offer.rates.rewardPercent }} %
                  </div>
                </div>
                <div v-if="offer.rates.cashbackPercent && offer.rates.cashbackPercent > 0" class="flex items-center">
                  <div class="text-base font-light text-gray-500 mr-auto">Кешбэк</div>
                  <div class="font-bold">
                    {{ offer.rates.cashbackPercent }}% YFC
                  </div>
                </div>
                <div class="flex items-center">
                  <div class="text-base font-light text-gray-500 mr-auto">КВ с превышения</div>
                  <div class="font-bold">
                    {{ offer.rates.excessPercent }} %
                  </div>
                </div>
              </div>
            </div>
            <div
              v-else
              class="box __no-shadow border-0 mx-7 bg-bid-card bid-card_data px-4 py-2 flex-col justify-center flex-1 text-center"
            >
              Индивидуальный расчёт комиссии
            </div>

            <div class="mt-4 mx-7 py-2 text-warning">
              <svg-lightning
                v-if="offer.response.autoOffer"
                v-tooltip="'Автопредложение'"
                height="32" width="32"
              />
            </div>

            <div class="absolute bottom-0 left-0 right-0 -mb-5 text-center">
<!--              v-if="!$store.getters.mobileMode"-->
              <button
                @click="selectOffer(offer.bankSlug, abandoned)"
                class="btn btn-primary w-6/12"
              >
                Подать
              </button>
              <!--          :href="'/bids/' + bidId + `/go-to-browser?bank=${offer.bankSlug}`"-->
<!--              <button
                v-if="$store.getters.mobileMode"
                @click="selectOffer(offer.bankSlug, abandoned, true)"
                class="btn btn-primary w-6/12"
              >
                Перейти в банк
              </button>-->
            </div>
          </div>
        </template>
        <template v-else>
          <div class="box mx-4 p-4 bg-gray flex flex-col items-center justify-center">
            В данный момент банк не смог рассмотреть заявку.
          </div>
        </template>
      </template>
      <template v-else>
        <div
          v-if="hasValidOffer"
          class="flex flex-col"
        >
          <div
            class="box __no-shadow border-0 mx-7 bg-bid-card bid-card_data px-4 py-2 flex-col justify-center flex-1 text-center">
            Получили ответ от банка...
          </div>
        </div>
        <div
          v-else
          class="flex flex-col"
        >
          <div
            class="box __no-shadow border-0 mx-7 bg-bid-card bid-card_data px-4 py-2 flex-col justify-center flex-1 text-center">
            Индивидуальное рассмотрение
          </div>
          <div class="absolute bottom-0 left-0 right-0 -mb-5 text-center">
            <!--              v-if="!$store.getters.mobileMode"-->
            <button
              @click="$emit('selectAbandoned', offer)"
              class="btn btn-primary w-6/12"
            >
              Подать
            </button>
          </div>
        </div>
      </template>
    </div>
  </div>
</template>

<script>
import SvgFullBankSlug from "@app/components/svg/banks/BankFullLogo.vue";
import { priceFilter } from "@app/util/filters";
import { getBankName } from "@/js/api/Enums/BankSlugEnum";
import { ContractTypesEnum, getContractTypeFullName } from "@/js/api/Enums/ContractTypesEnum";
import { getBgTypeName } from "@/js/api/Enums/BgTypesEnum";
import ApiBidService from "@/js/api/BidService";
import ContractTypeService from "@app/service/ContractTypeService";
import { TariffTypeEnum } from "@/js/api/Enums/EnumList";
import BankService from "@app/service/Bank/BankService";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import SvgInfo from "@app/components/svg/SvgInfo.vue";
import SvgLightning from "@app/components/svg/SvgLightning.vue";
import _ from 'lodash';

export default {
  name: "BidSingleResultItem",
  props: {
    bidId: {
      type: String
    },
    contractType: {
      type: Number,
    },
    offer: {
      type: [Object, String]
    },
    abandoned: {
      type: Boolean,
      default: false
    },
    abandonedSelect: {
      type: Boolean,
      default: false
    },
    restrictions: {
      type: Array,
      required: false,
      default: () => [],
    },
  },
  data() {
    return {
      errors: [],
      bankService: new BankService(this.$store),
      waitingMessage: 'Ожидаем ответ от банка'
    };
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v);
    }
  },
  components: {SvgLightning, SvgInfo, Loader, SvgFullBankSlug},
  computed: {
    selectedBanks: {
      get() {
        return this.$store.state.continueCreate.selectedBanks
      },
      set(value) {
        this.$store.commit('continueCreate/updateSelectedBanks', value)
      }
    },
    hasValidOffer() {
      if (!this.hasResponse) {
        return false;
      }

      return this.hasCalculatedCommission || this.shouldHideCommissionCalculation;
    },
    isCreditType() {
      return ContractTypeService.isCreditType(this.contractType);
    },
    commissionTitle() {
      if (!this.isCreditType) {
        return 'Нетто';
      }
      return 'Ставка от';
    },
    commissionSuffix() {
      if (this.contractType === ContractTypesEnum.CORPORATE_CREDIT.id) {
        return ' (от 3,5%)';
      }
      return '';
    },
    showCommissionFooter() {
      return this.isCreditType;
    },
    commissionFooterText() {
      if (this.offer?.response?.commission?.rateType === undefined) {
        return 'годовых';
      }

      const rateType = TariffTypeEnum.from(this.offer.response.commission.rateType);
      return rateType.getShortTitle();
    },

    multiBankRestrictions() {
      if (this.offer.loading) {
        return [];
      }

      const response = this.offer.response ?? {};
      const errors = [];

      if (this.restrictions.length) {
        return this.restrictions;
      }

      if (this.offer.loading) {
        return [];
      }

      if (!this.abandoned) {
        // Для альтернативных банков нет расчитанной комиссии на данном этапе, но по остальным должна быть
        if (_.isEmpty(response) || _.isEmpty(response.commission)) {
          errors.push('Отказ партнера');
        }
      }

      if (!this.offer.multiFilingMode) {
        errors.push('Партнер доступен только для индивидуальной подачи');
      }

        return errors;
    },

    isMultiBankCheckboxDisabled() {
      if (this.offer.loading) {
        return true;
      }
      return this.multiBankRestrictions.length > 0.
    },

    multiBankCheckboxTooltip() {
      return this.multiBankRestrictions.join('<br>');
    },

    hasResponseWithCommission() {
      const commission = this.offer?.response?.commission || {};
      return !_.isEmpty(commission);
    },

    shouldDisplayCommissionBlock() {
      return this.hasValidOffer;
    },
    hasResponse() {
      return !!this.offer.response && !this.offer.loading;
    },
    hasCalculatedCommission() {
      return !_.isEmpty(this.offer.response?.commission);
    },
    shouldHideCommissionCalculation() {
      return !!this.offer.response?.shouldHideCommission;
    },
    hasScoringErrors() {
      return !_.isEmpty(this.offer?.response?.messages);
    },
  },
  methods: {
    getBankName,
    getContractTypeFullName,
    getBgTypeName,

    async selectOffer(selectedBank, abandoned, mobile = false) {
      if (!this.hasValidOffer) {
        return;
      }
      this.$loader.show();
      if (mobile) {
        await ApiBidService.selectOffer(this.bidId, {bankSlugs: selectedBank, abandoned: abandoned});
        this.$store.commit('continueCreate/updateSelectedBanks', [])
        window.location = window.location.origin + '/bids/' + this.bidId + '/go-to-browser'
        setTimeout(() => {
          window.location = window.location.origin + '/bids/' + this.bidId
        }, 2000)

      } else {
        const data = await ApiBidService.selectOffer(this.bidId, {
          bankSlug: selectedBank,
          abandoned: abandoned
        });
        if (data) {
          this.$loader.hide();
          this.$store.commit('continueCreate/updateSelectedBanks', [])
          const desiredIndexPage = this.bankService.getAnketaEntryPage(selectedBank)
          this.$router.push({name: desiredIndexPage, params: {id: this.bidId}});
        }
      }

    },
    getOfferRatePercent(offer) {
      const effectiveRatePercent = offer.response.commission.netto;
      if (this.isCreditType) {
        return null;
      }

      if (this.isCreditType) {
        return offer.response.commission.rateValue || effectiveRatePercent;
      }
      return effectiveRatePercent;
    },
    isMinTariffType(offer) {
        return offer.response.commission.tariffType === 'MIN'
    },
    getBruttoBank(offer) {
      if (offer.response.commission.tariffType === 'RUB'){
        return null;
      }
      const effectiveRatePercent = offer.response.commission.basicTariffValue;
      if (this.isCreditType) {
        return null;
      }
      if(effectiveRatePercent < 100){
        return effectiveRatePercent;
      }
      return null;
    },
  }
};
</script>

<style lang="scss" scoped>
.bid-card_data .netto-bank{
  position: absolute;
  right: -10px;
  top: -10px;
  background-color: rgb(var(--color-primary));
  color: rgb(var(--color-text-on-primary-bg));
  padding: 4px 7px;
  border-radius: 20px;
}
</style>
