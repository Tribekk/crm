<template>
  <div>
    <template v-if="documentLoaded">
      <template v-if="hasDocuments">
        <div v-for="document in offerDocumentList" :key="document.name" class="row">
          <div class="col-12">
            <document-wrapper
              :bid-id="bid.id"
              :document="document"
              :is-editable="false"
            >
            </document-wrapper>
          </div>
        </div>
        <template v-if="showIssueDocumentList">
          <div v-for="document in issueDocumentList" :key="document.name" class="row">
            <div class="col-12">
              <document-wrapper
                :bid-id="bid.id"
                :document="document"
                :is-editable="false"
              />
            </div>
          </div>
        </template>
        <!-- Клиентские документы анкетты, необходисмые для загрузки в связи с наличием комментариев банка -->
        <documents-left-to-upload
          v-if="showRemainingDocuments"
          @generate="generateDocument"
          :documents="remainingList"
          :reload="loadOfferPackage"
        />
      </template>
      <template v-else>
        Не удалось получить список документов от банка
      </template>
    </template>
    <template v-else>
      <line-loader/>
    </template>
  </div>
</template>

<script>
import Ecp from "@app/components/Business/Ecp";
import { mapActions, mapGetters } from "vuex";
import _ from "lodash";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import { BidStatusEnum, DiscountRequestStatusEnum } from "@/js/api/Enums/EnumList";
import ApiBidService from "@/js/api/Bid/BidService";
import YoButton from "@app/components/_ui/YoButton.vue";
import ProposeProjectModal from "@app/Page/Bid/Show/Manager/Offer/ProposeProjectModal/ProposeProjectModal.vue";
import ApiWalletService from "@/js/api/Bid/WalletService";
import DocumentsLeftToUpload from "@app/Page/Bid/Show/Manager/Offer/DocumentsLeftToUpload/DocumentsLeftToUpload.vue";
import BidStatusesMixin from '@app/mixins/bid-statuses';
import DocumentWrapper from "@app/Page/Bid/Show/Manager/Documents/DocumentWrapper/DocumentWrapper.vue";
import { safePropertyChange } from "@app/util/vue-helper";
import ApiDocumentsService from "@/js/api/Bid/DocumentsService";
import RewardEditorModal from "@app/Page/Bid/Show/Manager/Offer/RewardEditorModal";
import {priceStringFilter} from "@app/util/filters";
import PageService from "@app/service/Page/PageService";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import { BankSlugsEnum } from "@/js/api/Enums/BankSlugEnum";
import DeliveryBlockFactory from "@app/Page/Bid/Show/Manager/Offer/DeliveryBlock/DeliveryBlockFactory.vue";
import DesiredDiscountModal from "@app/Page/Bid/Show/Manager/Offer/DesiredDiscountModal/DesiredDiscountModal.vue";
import {getBackendValidationErrorsPlain, handleRequestException} from "@app/util/helper";
import AdminRewardEditorModal from "@app/Page/Bid/Show/Manager/Offer/RewardEditorModal/AdminRewardEditorModal.vue";

export default {
  name: "Offer",
  components: {
    AdminRewardEditorModal,
    DesiredDiscountModal,
    DeliveryBlockFactory,
    RewardEditorModal,
    DocumentWrapper,
    DocumentsLeftToUpload, ProposeProjectModal, YoButton, LineLoader
  },
  mixins: [BidStatusesMixin],
  filters: {
    priceStringFilter
  },
  data() {
    return {
      documentLoaded: false,
      ecp: new Ecp(),
      pageService: new PageService(this.$store),
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      packages: 'bid/packages',
      commission: 'bid/commission',
      integrationSettings: 'bid/integrationSettings',
      wallet: 'bid/wallet',
    }),
    isAdmin() {
      return this.$store.getters["user/isAdmin"];
    },
    isMultiBid() {
      return !!this.bid.multibid_group;
    },
    hasDocuments() {
      return !_.isEmpty(this.offerDocumentList);
    },
    remainingList() {
      return this.packages.questionnaireRemainingList;
    },
    offerDocumentList() {
      return this.packages.offer;
    },
    issueDocumentList() {
      return this.packages.issue;
    },
    showBidConfirmMessage() {
      return BidStatusEnum.from(this.bid.status)
        .equals(BidStatusEnum.STATUS_PROPOSAL_SENT);
    },
    showPaymentWaitingMessage() {
      return BidStatusEnum.from(this.bid.status)
        .equals(BidStatusEnum.STATUS_PROPOSAL_ACCEPTED);
    },
    showBidReleaseMessage() {
      return BidStatusEnum.from(this.bid.status)
        .equals(BidStatusEnum.STATUS_RELEASED);
    },
    showIssueDocumentList() {
      return BidStatusEnum.from(this.bid.status)
        .in(BidStatusEnum.STATUS_RELEASED, BidStatusEnum.STATUS_CLOSED);
    },
    hasRemainingDocuments() {
      return this.remainingList.length > 0;
    },
    hasOnlyAnketaRemaining() {
      if (this.remainingList.length > 1) {
        return false;
      }
      return this.remainingList.find(document => document.name === 'doc_anketa') !== undefined;
    },
    showRemainingDocuments() {
      // Не требуется отображать список, если в нем только один документ - анкета
      if (this.hasOnlyAnketaRemaining) {
        return false;
      }
      return BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_PROPOSAL_SENT)
        && this.hasRemainingDocuments;
    },
    /**
     * Документы в разделе "Согласия"
     */
    consentPersonalDataDocuments() {
      const filter = document => document.section === 'consent_personal_data';
      return this.packages.additionalQuestionnaire.filter(filter);
    },
    isEditableReward() {
      return BidStatusEnum.from(this.bid.status)
        .equals(BidStatusEnum.STATUS_PROPOSAL_SENT);
    },
  },
  created() {
    const promises = [
      this.loadQuestionnairePackage(),
      this.loadOfferPackage(),
      this.loadIssuePackage(),
    ];
    // заполнение доставки на согласовании
    if (this.integrationSettings.delivery_on_proposal_sent && BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_PROPOSAL_SENT)) {
      promises.push(this.loadDeliveryTypes().then(this.loadDeliveryInfo));
    } else {
      if (this.statusIsReleased) {
        promises.push(this.loadDeliveryTypes().then(this.loadDeliveryInfo));
      }
    }
  },
  methods: {
    ...mapActions({
      loadPackage: 'bid/loadQuestionnairePackage',
      loadBid: 'bid/loadBid',
    }),
    loadOfferPackage() {
      return this.$store.dispatch('bid/loadOfferPackage', this.bid.id);
    },
    loadQuestionnairePackage() {
      return this.$store.dispatch('bid/loadQuestionnairePackage', this.bid.id);
    },
    loadIssuePackage() {
      return this.$store.dispatch('bid/loadIssuePackage', this.bid.id);
    },
    loadDeliveryTypes() {
      return this.$store.dispatch('bid/loadDeliveryTypes', this.bid.id);
    },
    loadDeliveryInfo() {
      return this.$store.dispatch('bid/loadDeliveryInfo', this.bid.id);
    },
    async applyCommissionChange() {
      this.$loader.show();
      try {
        const response = await ApiBidService.applyFinalCommission(
          this.bid.id, {finalCommission: this.commission.agent.finalCommission}
        );

        if (!_.isEmpty(response.note?.errors)) {
          safePropertyChange(this.commission, response)
          return this.$loader.hide();
        }

        //await this.loadCommissionsAndWallet();
        this.$store.commit('bid/fillCommission', response);
        this.loadOfferPackage();

        this.$toast.success('Успешно');
      } catch (e) {
        if (e?.response?.status === 400) {
          this.$toast.error(getBackendValidationErrorsPlain(e.response.data.errors).join('\n'))
        } else if (e?.response?.status === 403) {
          this.$toast.error('Изменение комиссии недоступно в связи с настройками банка');
        }
        this.loadCommissionsAndWallet();
      }
      this.$loader.hide();
    },

    async resetToBase() {
      this.$loader.show();
      try {
        const response = await ApiBidService.resetToBase(this.bid.id);

        if (!_.isEmpty(response.note?.errors)) {
          safePropertyChange(this.commission, response)
          return this.$loader.hide();
        }

        console.log(response);
        await this.loadCommissionsAndWallet();
        this.loadOfferPackage();

        this.$toast.success('Успешно');
      } catch (e) {
        handleRequestException(e, this.$toast);
        this.loadCommissionsAndWallet();
      }
      this.$loader.hide();
    },
    async spendYoCoins(amount) {
      this.$loader.show();
      try {
        let response = await ApiWalletService.spendYoCoins(this.bid.id, amount);
        console.log(response);
        //await this.loadCommissionsAndWallet()
        this.$store.commit('bid/fillCommission', response);
        this.loadWallet();
        this.loadOfferPackage();

        this.$toast.success('Успешно');
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      this.$loader.hide();
    },
    async refundYoCoins(amount) {
      this.$loader.show();
      try {
        let response = await ApiWalletService.refundYoCoins(this.bid.id, amount);

        console.log(response.data);
        //await this.loadCommissionsAndWallet();
        this.$store.commit('bid/fillCommission', response);

        this.loadWallet();
        this.loadOfferPackage();

        this.$toast.success('Успешно');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },
    async generateDocument(document) {
      this.$loader.show();
      try {
        await ApiDocumentsService.generateDocument(this.bid.id, document.name);
        this.$toast.success('Документ сгенерирован');
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },
    async loadWallet() {
      await this.$store.dispatch('bid/loadWallet', this.bid.id);
    },
    async loadCommissionsAndWallet() {
      await this.$store.dispatch('bid/loadWallet', this.bid.id);
      await this.$store.dispatch('bid/loadCommission', this.bid.id);
    },
  }
}
</script>
<style lang="scss" scoped>
.alert {
  & .reward-notification {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
  }

  & .draft-notification {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
}
</style>
