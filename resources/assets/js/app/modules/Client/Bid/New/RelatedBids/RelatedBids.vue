<template>
  <div>
    <div
      v-if="!dataLoading"
      class="related-bids"
    >
      <div class="related-bids__items">
        <div
          v-for="attachedBid in bid.attachedBankSlugs"
          :key="attachedBid.bankSlug"
          class="related-bids__item box flex items-stretch border border-gray-200 border-2 mt-4 p-4 flex-col md:flex-row gap-6"
        >
          <div class="flex-1 flex items-center justify-center flex-col">
            <bank-full-logo :bank-slug="attachedBid.bankSlug" class="bank-logo" height="35"/>
            <bid-number
              :bid="attachedBid"
              class="mt-2"
            />
          </div>
          <div class="flex-1 flex justify-space-between items-center related-bids__gray-block">
            <div class="flex-1">
              <div class="flex justify-space-between gap-2">
                <div class="nowrap text-gray-400">
                  Тариф, {{ getTariffShortTitle(attachedBid) }}
                </div>
                <div
                  v-if="attachedBid.commission.tariffValue"
                  class="text-right font-bold"
                >
                  {{ attachedBid.commission.tariffValue | priceFilter }}{{ getTariffUnit(attachedBid) }}
                </div>
                <div v-else class="nowrap text-gray-400">-</div>
              </div>
              <div class="flex justify-space-between gap-2">
                <div class="text-gray-400">Комиссия</div>
                <div
                  v-if="attachedBid.commission.finalCommission"
                  class="nowrap font-bold"
                >
                  {{ attachedBid.commission.finalCommission | priceFilter }}₽
                </div>
                <div v-else class="nowrap text-gray-400">-</div>
              </div>
            </div>
          </div>
          <div class="flex-1 related-bids__gray-block">
            <div class="flex justify-space-between gap-2">
              <div class="text-gray-400">КВ</div>
              <div
                v-if="attachedBid.commission.finalRewardPercent"
                class="font-bold"
              >
                {{ attachedBid.commission.finalRewardPercent | priceFilter }}%
              </div>
              <div v-else class="nowrap text-gray-400">-</div>
            </div>
            <div class="flex justify-space-between gap-2">
              <div class="text-gray-400">Кэшбэк</div>
              <div
                v-if="attachedBid.commission.cashbackPercent"
                class="nowrap font-bold"
              >
                {{ attachedBid.commission.cashbackPercent | priceFilter }}% YFC
              </div>
              <div v-else class="nowrap text-gray-400">-</div>
            </div>
            <div class="flex justify-space-between gap-2">
              <div class="nowrap text-gray-400">КВ с превышения</div>
              <div
                v-if="attachedBid.commission.rewardExcessPercent"
                class="font-bold"
              >
                {{ attachedBid.commission.rewardExcessPercent | priceFilter }}%
              </div>
              <div v-else class="nowrap text-gray-400">-</div>
            </div>
          </div>
          <div class="flex flex-col items-center justify-center status-col">
            <div>
              {{ attachedBid.statusTitle }}
            </div>
            <div
                v-if="shouldDisplayProcessingStatus(attachedBid)"
                class="text-center"
            >
              {{ BidProcessingStatusEnum.from(attachedBid.processingStatus).getTitle() }}
              <span
                  v-if="shouldDisplayProcessingStatusInfo(attachedBid)"
                  class="ml-1"
              >
                <svg-info
                    v-tooltip="{content: getDisplayProcessingStatusTooltip(attachedBid), html: true}"
                    class="lucide w-4 h-4"
                />
              </span>
            </div>
          </div>
          <div class="flex flex-wrap flex-wrap-reverse items-center justify-space-between md:justify-end">
            <div
              v-tooltip="getGoToBidButtonTooltip(attachedBid)"
              class="text-center w-100"
            >
              <router-link
                :is="isLinkDisabledForBid(attachedBid) ? 'button' : 'router-link'"
                :to="{name :'bid-view', params: {id: attachedBid.id}}"
                :key="attachedBid.id"
                :disabled="isLinkDisabledForBid(attachedBid)"
                target="_blank"
                class="btn btn-primary py-1.5"
              >
                Перейти
              </router-link>
            </div>
          </div>
          <div
            v-if="!isAgent"
            class="flex items-center"
          >
            <v-dropdown :ref="`bid-sync-${attachedBid.id}`" popover-class="popover-list" :blur="false">
              <svg-more-vertical class="_icon pointer"/>
              <template #popper>
                <div class="dropdown-menu">
                  <ul class="dropdown-content">
                    <li class="pointer">
                      <div
                        @click.prevent="() => {syncFromBank(attachedBid); hideAllPoppers()}"
                        class="dropdown-item cursor-pointer"
                      >
                        <svg-refresh class="lucide w-4 h-4 mr-2"/>
                        Обновить данные
                      </div>
                    </li>
                  </ul>
                </div>
              </template>
            </v-dropdown>
          </div>
        </div>
      </div>
    </div>
    <line-loader v-else/>
  </div>
</template>

<script>
import {mapActions, mapGetters} from "vuex";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import {BidStatusEnum, TariffTypeEnum, BidProcessingStatusEnum} from "@/js/api/Enums/EnumList";
import {priceFilter} from "@app/util/filters";
import BankFullLogo from "@app/components/svg/banks/BankFullLogo.vue";
import SvgCalendar from "@app/components/svg/SvgCalendar.vue";
import SvgUser from "@app/components/svg/SvgUser.vue";
import SvgMoreVertical from "@app/components/svg/SvgMoreVertical.vue";
import SvgRefresh from "@app/components/svg/SvgRefresh.vue";
import ApiBidService from "@/js/api/BidService";
import { hideAllPoppers } from 'floating-vue'
import BidNumber from "@app/modules/Client/Bid/New/RelatedBids/BidNumber/BidNumber.vue";
import SvgInfo from "@app/components/svg/SvgInfo.vue";

export default {
  name: "RelatedBids",

  components: {
    SvgInfo,
    BidNumber,
    SvgRefresh, SvgMoreVertical, SvgUser, SvgCalendar,
    BankFullLogo,
    LineLoader
  },

  filters: {
    priceFilter,
  },

  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isAgent: 'user/isAgent'
    }),
  },

  data() {
    return {
      BidProcessingStatusEnum,
      TariffTypeEnum,
      dataLoading: false,
    }
  },

  methods: {
    hideAllPoppers,
    ...mapActions({
      loadBid: 'bid/loadBid',
    }),
    getTariffShortTitle(bid) {
      if (!bid.commission.tariffType) {
        return 'годовых';
      }
      return TariffTypeEnum.from(bid.commission.tariffType).getShortTitle();
    },
    getTariffUnit(bid) {
      if (!bid.commission.tariffType) {
        return ''
      }
      return TariffTypeEnum.from(bid.commission.tariffType).getUnit();
    },
    goToBid(bid) {
      this.$router.push({name: 'bid-view', params: {id: bid.id}})
    },
    isLinkDisabledForBid(bid) {
      if (!BidStatusEnum.from(bid.status).in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
        return false;
      }
      return !bid.isDetachedFromMultiBank;
    },
    getGoToBidButtonTooltip(bid) {
      if (this.isLinkDisabledForBid(bid)) {
        return 'Недоступно на текущем статусе';
      }
      return ''
    },
    async syncFromBank(bid) {
      this.$loader.show();
      await ApiBidService.syncFromBank(bid.id)
        .then(() => {
          this.$toast.success('Успешно обновлено');
          this.loadBid(this.bid.id);
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => {
          this.$loader.hide();
        })
    },

    shouldDisplayProcessingStatus(bid) {
      if (!BidStatusEnum.from(bid.status).in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
        return false;
      }
      return !BidProcessingStatusEnum.from(bid.processingStatus).in(BidProcessingStatusEnum.FILLING);
    },

    shouldDisplayProcessingStatusInfo(bid) {
      return this.getProcessingStatusNotifications(bid).length > 0;
    },

    getDisplayProcessingStatusTooltip(bid) {
      return this.getProcessingStatusNotifications(bid).join('<br>');
    },

    getProcessingStatusNotifications(bid) {
      if (bid.scoringErrors.length) {
        return bid.scoringErrors;
      }

      const processingStatus = BidProcessingStatusEnum.from(bid.processingStatus);

      if (processingStatus.equals(BidProcessingStatusEnum.REFILLING)) {
        return ['Обнаружились ошибки заполнения. Перейдите в заявку для устранения'];
      }

      if (bid.isDetachedFromMultiBank && processingStatus.equals(BidProcessingStatusEnum.READY_FOR_SIGN)) {
        return ['Перейдите в заявку для подписания в индивидуальном порядке']
      }

      return [];
    },

  },

}
</script>

<style lang="scss" scoped>
.related-bids {
  margin-top: 22px;
  align-items: stretch;

  .related-bids__item {

    .related-bids__gray-block {
      padding: .5em 1em;
      border-radius: .5em;
      background-color: #F9F9FF;
    }

    .bank-logo {
      min-width: 120px;
    }
  }
}

@media (min-width: 768px) {
  .status-col {
    width: 10%;
  }
}
</style>
