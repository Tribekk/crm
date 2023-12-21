<template>
  <div>

    <template v-if="commissionLoaded">
      <div v-if="showBidConfirmMessage" class="alert alert-success">
        Поздравляем! Ваша заявка одобрена. Ниже вы можете ознакомиться с документами
      </div>

      <div v-if="showPaymentWaitingMessage" class="alert alert-success">
        Поздравляем! Заявка успешно подписана и ожидает оплаты. После поступления денежных средств заявка будет выдана
      </div>

      <div v-if="showBidReleaseMessage" class="alert alert-success">
        Поздравляем! Выша заявка выдана. Можете ознакомится с документами
      </div>

      <div
        v-if="showRewardNotification"
        class="alert alert-info"
      >
        <div class="reward-notification">
            <span>
              Внимание!
              <template v-if="isDiscountApproved">
                Банк согласовал скидку в размере <b>{{
                  commission.desiredDiscountInfo.desiredDiscount | priceStringFilter
                }} ₽</b>.
              </template>
              <template v-if="isDiscountDeclined">
                Банк не согласовал запрошенную скидку.
              </template>
              Окончательная комиссия для клиента {{ bid.principal.short_name }}:
              <b>{{ commission.agent.finalCommission | priceStringFilter }} ₽</b>.
              Ваше КВ составит: <b>{{ commission.agent.reward.finalReward | priceStringFilter }} ₽</b>
              <template v-if="isDiscountRequested">
                . <i>(Запрошена скидка {{ commission.desiredDiscountInfo.desiredDiscount | priceStringFilter }} ₽)</i>
              </template>
            </span>
          <div class="flex gap-2">
            <button
              v-if="showDiscountRequestModalButton"
              @click="showDesiredDiscountModal" class="btn btn-secondary"
            >
              Запросить скидку
            </button>
            <button
              v-if="integrationSettings.change_commission"
              @click="showRewardModal"
              class="btn btn-secondary"
            >
              Изменить комиссию
            </button>
          </div>
        </div>
      </div>

      <admin-reward-editor-modal
        v-if="isAdmin"
        @apply="applyCommissionChange"
        @reset="resetToBase"
        @spendYoCoins="spendYoCoins"
        @refundYoCoins="refundYoCoins"
        :is-editable="isEditableReward"
        :bid="bid"
        :commission="commission"
        :wallet="wallet"
        ref="adminRewardEditorModal"
      />
      <reward-editor-modal
        v-else
        @apply="applyCommissionChange"
        @reset="resetToBase"
        @spendYoCoins="spendYoCoins"
        @refundYoCoins="refundYoCoins"
        :is-editable="isEditableReward"
        :bid="bid"
        :commission="commission"
        :wallet="wallet"
        ref="rewardEditorModal"
      />

      <desired-discount-modal
        ref="desiredDiscountModal"
      />
    </template>
    <template v-else>
      <line-loader/>
    </template>
    <template v-if="documentLoaded">
      <template v-if="hasDocuments">
        <div v-for="document in offerDocumentList" :key="document.name" class="row">
          <div class="col-12">
            <document-wrapper
              :bid-id="bid.id"
              :document="document"
              :is-editable="false"
            >
              <template v-if="showProposeProjectButton(document)" v-slot:buttons>
                <yo-button
                  @click="showProposeProjectModal"
                  class="btn-primary"
                  label="Направить"
                />
              </template>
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

        <div
          v-if="canReturnToDraft"
          class="alert alert-info mt-5"
        >
          <div class="draft-notification">
            <span>
              Для внесения изменений в проект, верните заявку в статус "Черновик", внесите изменения и подайте повторно
            </span>
            <button @click="showReturnToDraftModal" class="btn btn-secondary">
              Вернуть в черновик
            </button>
          </div>
        </div>

        <!-- Клиентские документы анкетты, необходисмые для загрузки в связи с наличием комментариев банка -->
        <documents-left-to-upload
          v-if="showRemainingDocuments"
          @generate="generateDocument"
          :documents="remainingList"
          :reload="loadOfferPackage"
        />

        <propose-project-modal
          @apply="proposeProject"
          ref="proposeProjectModal"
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
      commissionLoaded: false,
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
    showRewardNotification() {
      if (!BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_PROPOSAL_SENT)) {
        return false;
      }
      if (this.$store.getters['bid/bankConfig'].abandoned ?? false) {
        return false;
      }
      return this.$store.getters['user/isAgent']
        || (this.$store.getters['user/isSubAgent'] && this.$store.getters["user/subAgent/hasRewardEdit"])
        || this.$store.getters['user/hasPermission']('bids.read-all')
    },
    shouldRefreshAnketa() {
      const filter = document => document.name === 'doc_anketa' && !!document.comment;
      return this.packages.questionnaire.some(filter);
    },
    shouldCheckCreditHistory() {
      return this.integrationSettings.auto_offer_availability_check
        && this.bid.auto_offer
        && !this.bid.is_accepted;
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
    canReturnToDraft() {
      // TODO: вынести в сервис
      if (this.bid.bank_slug !== BankSlugsEnum.BANK_KUBAN_CREDIT.slug) {
        return false;
      }
      if (!this.bid.auto_offer) {
        return false;
      }
      return this.bid.status === BidStatusEnum.STATUS_PROPOSAL_SENT.id;
    },
    showDiscountRequestModalButton() {
      const enabled = this.$store.getters['bid/bankConfig'].discountRequestEnabled ?? false;
      if (!enabled) {
        return false;
      }
      return !_.isEmpty(this.commission) && _.isEmpty(this.commission.desiredDiscountInfo);
    },
    isDiscountRequested() {
      return this.commission?.desiredDiscountInfo?.status === DiscountRequestStatusEnum.REQUESTED.getId();
    },
    isDiscountApproved() {
      return this.commission?.desiredDiscountInfo?.status === DiscountRequestStatusEnum.APPROVED.getId();
    },
    isDiscountDeclined() {
      return this.commission?.desiredDiscountInfo?.status === DiscountRequestStatusEnum.DECLINED.getId();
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

    this.$store.dispatch('bid/loadCommission', this.bid.id)
      .then(() => {
        this.commissionLoaded = true;
      })
    this.$store.dispatch('bid/loadWallet', this.bid.id)
      .then(() => {
        this.documentLoaded = true;
      })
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
    showProposeProjectButton(document) {
      if (!BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_PROPOSAL_SENT)) {
        return false;
      }
      return document.name === 'doc_bg_project';
    },
    showProposeProjectModal() {
      this.$refs.proposeProjectModal.show();
    },
    async proposeProject({file, comment}) {
      this.$loader.show();
      try {
        const status = await ApiBidService.proposeProject(this.bid.id, {file, comment});
        this.$store.commit('bid/setBidStatus', status);
        this.$toast.success('Проект успешно направлен');
        this.$refs.proposeProjectModal.hide();

        this.loadOfferPackage()
      } catch (e) {
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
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
    showRewardModal() {
      if (this.isAdmin) {
        this.$refs.adminRewardEditorModal.show();
      } else {
        this.$refs.rewardEditorModal.show();
      }
    },
    showDesiredDiscountModal() {
      this.$refs.desiredDiscountModal.show();
    },
    showReturnToDraftModal() {
      return ConfirmModal.show({
        title: 'Смена статуса заявки',
        message: 'Вы уверены, что хотите изменить статус заявки на "Черновик"?',
        confirmText: 'Да, сменить статус',
        declineText: 'Нет',
        confirmHandler: () => {
          ConfirmModal.hide();
          this.$loader.show();
          ApiBidService.returnToDraft(this.bid)
            .then((status) => {
              this.$store.commit('bid/setBidStatus', status);
              this.$toast.success('Успешно');
            })
            .finally(() => {
              this.$loader.hide();
            });
        }
      });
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
