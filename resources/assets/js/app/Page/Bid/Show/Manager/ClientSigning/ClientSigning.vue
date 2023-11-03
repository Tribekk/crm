<template>
  <div>
    <accordion
      :is-expanded="true"
      title="Ссылка на подписание на YoBox"
      state="ACCEPTED"
    >
      <template v-if="!isQuestionnaireSignable">
        Первичного подписания не требует
      </template>
      <template v-else-if="yofinBidList.length">
        <div
          class="bank-list grid grid-cols-12 xl:grid-cols-12 2xl:grid-cols-10 gap-4"
        >
          <template v-for="bid in yofinBidList">
           <yofin-bank-block v-model="selectedForSigningBanks" :bid="bid" :key="bid.id" />
          </template>
        </div>
        <div>
          <yo-button
            @click="getYofinSigningLink"
            :disabled="isYofinSigningLinkButtonDisabled"
            label="Получить ссылку для подписания"
            class-list="btn-primary w-100"
          />
        </div>
      </template>
      <template v-else-if="isMultiBankMasterBid">
        <template v-if="shouldCheckForPostScoreResults">
          Ожидаем результаты проверок от банков
        </template>
        <template v-else>
          Нет заявок, готовых к подписанию
        </template>
      </template>
      <template v-else>
        <template v-if="shouldCheckForPostScoreResults">
          Ожидаем ответа от банка
        </template>
        <template v-else>
          Заявка не готова к подписанию
        </template>
      </template>
    </accordion>
    <accordion
      v-if="externalBidList.length"
      :is-expanded="true"
      title="Ссылка подписание на сайте партнера"
      state="ACCEPTED"
    >
      <div
        class="bank-list grid grid-cols-12 xl:grid-cols-12 2xl:grid-cols-10 gap-4"
      >
        <template v-for="bid in externalBidList">
          <external-bank-block :bid="bid" :key="bid.id" />
        </template>
      </div>

    </accordion>
  </div>

</template>

<script>
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import {mapActions, mapGetters} from "vuex";
import YoButton from "@app/components/_ui/YoButton.vue";
import ApiBidService from "@/js/api/Bid/BidService";
import {BidProcessingStatusEnum, BidStatusEnum} from "@/js/api/Enums/EnumList";
import YofinBankBlock from "@app/modules/Client/Bid/New/ClientSigning/YofinBankBlock.vue";
import ExternalBankBlock from "@app/modules/Client/Bid/New/ClientSigning/ExternalBankBlock.vue";

export default {
  name: "ClientSigning",
  components: {YofinBankBlock, YoButton, Accordion, ExternalBankBlock},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isMultiBankMasterBid: 'bid/isMultiBankMasterBid',
      shouldCheckForPostScoreResults: 'bid/shouldCheckForPostScoreResults',
      isMultiBankChildBid: 'bid/isMultiBankChildBid',
    }),
    isQuestionnaireSignable() {
      return this.bid.attachedBankSlugs.some(bid => bid.bankConfig.isQuestionnaireSignable);
    },
    yofinBidList() {
      return this.signableBidList
        // TODO: YF-401. Вынести в enum
        .filter(bid => bid.signingInfo.destination !== 'EXTERNAL');
    },
    externalBidList() {
      return this.signableBidList
        // TODO: YF-401. Вынести в enum
        .filter(bid => bid.signingInfo.destination === 'EXTERNAL');
    },
    signableBidList() {
      return this.bid.attachedBankSlugs
        .filter(bid => {
            return this.bid.selected_banks.includes(bid.bankSlug)
              && (
                (this.isMultiBankMasterBid && !bid.isDetachedFromMultiBank)
                || (this.isMultiBankChildBid && bid.isDetachedFromMultiBank)
                || (!this.isMultiBankMasterBid && !this.isMultiBankChildBid)
              )
              && BidStatusEnum.from(bid.status).in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)
              && BidProcessingStatusEnum.from(bid.processingStatus).equals(BidProcessingStatusEnum.READY_FOR_SIGN)
              && bid.bankConfig.isQuestionnaireSignable
          }
        );
    },
    readyToSignBanksAmount() {
      return this.yofinBidList.length;
    },
    isYofinSigningLinkButtonDisabled() {
      return this.selectedForSigningBanks.length === 0;
    },
    signingBanksStorageKey() {
      return `selectedForSigningBanks_${this.bid.id}`;
    },
  },
  data() {
    return {
      selectedForSigningBanks: [],
      // Список банков, с которых было снято выделение в процессе ожидания ответа от банков
      deselectedBanks: [],
    }
  },
  mounted() {
    this.fillSelectedForSigningBanks();
  },
  methods: {
    ...mapActions({
      loadPostScoringResult: 'bid/loadPostScoringResult',
    }),
    getYofinSigningLink() {
      const params = {
        page: 'client-bid-new-documents',
        bankSlugs: this.selectedForSigningBanks,
      }
      this.$loader.show();
      return ApiBidService.getClientSigningHash(this.bid.id, params)
        .then(({link}) => {
          this.$clipboard(link);
          this.$toast.success('Ссылка скопирована в буфер обмена');
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide())
    },
    toggleBankSelection(e, bid) {
      if (!e.target.checked) {
        this.deselectedBanks.push(bid.bankSlug);
      } else {
        const index = this.deselectedBanks.findIndex(bankSlug => bankSlug === bid.bankSlug);
        if (index !== -1) {
          this.deselectedBanks.splice(index, 1);
        }
      }
    },
    fillSelectedForSigningBanks() {
      this.selectedForSigningBanks = JSON.parse(localStorage.getItem(this.signingBanksStorageKey) ?? '[]');
    }
  },
  watch: {
    readyToSignBanksAmount() {
      this.yofinBidList.forEach(bid => {
        // Если с банка был снят выбор, то обновлении списка делаем на это проверку, чтобы он не был выбран без ведома пользователя
        if (!this.deselectedBanks.includes(bid.bankSlug) && !this.selectedForSigningBanks.includes(bid.bankSlug)) {
          this.selectedForSigningBanks.push(bid.bankSlug)
        }
      });
    },
    selectedForSigningBanks: {
      deep: true,
      handler(list) {
        localStorage.setItem(this.signingBanksStorageKey, JSON.stringify(list));
      },
    }
  },
}
</script>
<style lang="scss" scoped>
.bank-list {
  padding: 12px;
}
</style>
