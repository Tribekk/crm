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

        <div v-if="showConsentPersonalDataAlert" class="row">
          <div class="col-12">
            <div class="alert alert-info mt-4">
              <label>
                <input v-model="bid.extended.consent_received" @change="consentReceivedOnChange"
                       :disabled="disabledConsentPersonalData" type="checkbox" class="mb-1 mr-2">
                <small>Выражаю свое согласие на осуществление YoFin и его партнерами, как Операторами персональных
                  данных
                  в том числе с привлечением третьих лиц, обработки, извлечение, использование, передачу моих
                  персональных
                  данных, также выражаю согласие на получение партнёрами YoFin кредитного отчёта из одного или
                  нескольких
                  бюро кредитных историй</small>
              </label>
            </div>
          </div>
        </div>

        <delivery-block-factory
          v-if="showDeliveryBlock"
          :bank-slug="bid.bank_slug"
        />

        <div v-if="showWaitingSignLinkMessage" class="alert alert-warning">
          Ожидаем получения ссылки на подписание
        </div>
        <div
          v-else
          class="row"
        >
          <div class="col-12">
            <button
              v-if="showSignButton"
              @click="confirmSign"
              class="btn btn-success mt-2"
            >
              Подписать документы
            </button>
            <yo-button
              v-else-if="shouldShowObtainSignLinkButton"
              @click="handleSignLinkCopy"
              label="Получить ссылку для подписания"
              class="btn-success mt-2"
            />
            <yo-button
              v-else-if="showAcceptOfferWithoutSignButton"
              @click="confirmOfferWithoutSignature"
              label="Принять предложение"
              class="btn-success mt-2"
            />
            <yo-button
              v-if="showCommissionButton"
              @click="showRewardModal"
              label="Комиссия"
              class="btn-success mt-2"
            />
            <yo-button
              v-if="showReturnToProposalSent"
              @click="returnToProposalSent"
              label="Вернуть на Одобрено"
              class="btn-warning mt-2"
            />
          </div>
        </div>

        <div v-if="showRefreshAutogeneratedDocumentsBlock" class="alert alert-warning mt-4">
          В случае если документы не соответствуют с банковскими, вы можете обновить из из банка.
          <button @click="showRefreshAutogeneratedDocumentsModal" class="btn btn-pending">
            Обновить
          </button>
        </div>

        <signer-link-block
          v-if="signing.link"
          :sign-link="signing.link"
          class="mt-4"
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
import { AnketaSourceEnum, BidStatusEnum, DiscountRequestStatusEnum } from "@/js/api/Enums/EnumList";
import confirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import ApiEcpService from "@/js/api/Bid/EcpService";
import ApiBidService from "@/js/api/Bid/BidService";
import YoButton from "@app/components/_ui/YoButton.vue";
import ProposeProjectModal from "@app/modules/Client/Bid/New/Offer/ProposeProjectModal/ProposeProjectModal.vue";
import ApiWalletService from "@/js/api/Bid/WalletService";
import DocumentsLeftToUpload from "@app/modules/Client/Bid/New/Offer/DocumentsLeftToUpload/DocumentsLeftToUpload.vue";
import BidStatusesMixin from '@app/mixins/bid-statuses';
import DocumentWrapper from "@app/modules/Client/Bid/New/Documents/DocumentWrapper/DocumentWrapper.vue";
import { safePropertyChange } from "@app/util/vue-helper";
import SignerLinkBlock from "@app/components/Business/Bid/_components/SignerLinkBlock.vue";
import ApiDocumentsService from "@/js/api/Bid/DocumentsService";
import ApiCreditHistoryService from "@/js/api/Bid/CreditHistoryService";
import ApiBidServiceV1 from "@/js/api/BidService";
import RewardEditorModal from "@app/modules/Client/Bid/New/Offer/RewardEditorModal";
import {priceStringFilter} from "@app/util/filters";
import PageService from "@app/service/Page/PageService";
import { CONTRACT_TYPES_LIST } from "@app/util/constants";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import { BankSlugsEnum } from "@/js/api/Enums/BankSlugEnum";
import SignServiceFactory from "./_service/_factories/SignServiceFactory";
import DeliveryBlockFactory from "@app/modules/Client/Bid/New/Offer/DeliveryBlock/DeliveryBlockFactory.vue";
import DesiredDiscountModal from "@app/modules/Client/Bid/New/Offer/DesiredDiscountModal/DesiredDiscountModal.vue";
import {getBackendValidationErrorsPlain, handleRequestException} from "@app/util/helper";
import AdminRewardEditorModal from "@app/modules/Client/Bid/New/Offer/RewardEditorModal/AdminRewardEditorModal.vue";

export default {
  name: "Offer",
  components: {
    AdminRewardEditorModal,
    DesiredDiscountModal,
    DeliveryBlockFactory,
    RewardEditorModal,
    SignerLinkBlock,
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
      signing: {
        hash: null,
        endpoint: null,
      },
      signService: null,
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
    showWaitingSignLinkMessage() {
      return BidStatusEnum.from(this.bid.status)
        .equals(BidStatusEnum.STATUS_PROPOSAL_SENT) && this.bid.processing_status === 'WAITING_SIGN_LINK';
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
    showSignButton() {
      if (!this.$store.getters['user/isClient']) {
        return false;
      }
      return BidStatusEnum.from(this.bid.status)
        .equals(BidStatusEnum.STATUS_PROPOSAL_SENT);
    },
    shouldShowObtainSignLinkButton() {
      if (
        !this.$store.getters['user/isAgent']
        && !this.$store.getters['user/isSubAgent']
        && !this.$store.getters['user/hasPermission']('bids.read-all')
      ) {
        return false;
      }
      if (this.signing.hash) {
        return false;
      }
      if (this.integrationSettings.accept_offer_without_sign === true) {
        return false;
      }
      return BidStatusEnum.from(this.bid.status)
        .equals(BidStatusEnum.STATUS_PROPOSAL_SENT);
    },
    /**
     * Отображать ли кнопку "Принять предложение"
     * @returns {*}
     */
    showAcceptOfferWithoutSignButton() {
      return this.integrationSettings.accept_offer_without_sign && BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_PROPOSAL_SENT)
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
    showDeliveryBlock() {
      // для Элфина доставка заполняется на Согласовании
      if (this.integrationSettings.delivery_on_proposal_sent && BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_PROPOSAL_SENT)) {
        return true
      }

      return this.statusIsReleased
        && this.bid.bank_slug !== BankSlugsEnum.BANK_MODULE.slug
        && this.bid.bank_slug !== BankSlugsEnum.BANK_URAL_FD.slug;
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

    /**
     * Все документы в разделе "Согласия" подписаны
     *
     * @returns {boolean}
     */
    consentPersonalDataDocumentsIsSigned() {
      return this.consentPersonalDataDocuments.filter((document) => {
        return document.signed === false && document.needToSign === true;
      }).length === 0;
    },

    /**
     * Отображать ли согласие ПДн
     * @returns {*}
     */
    showConsentPersonalDataAlert() {
      if (!this.integrationSettings.documentsAdditional) {
        return false
      }
      return this.bid.auto_offer
        && (this.$store.getters['user/isAgent']
          || this.$store.getters['user/isSubAgent']
          || this.$store.getters['user/isClient']);
    },

    /**
     * Заблокирован ли чекбокс
     */
    disabledConsentPersonalData() {
      return this.bid.status !== BidStatusEnum.STATUS_PROPOSAL_SENT.id
        || this.consentPersonalDataDocumentsIsSigned;
    },
    isEditableReward() {
      return BidStatusEnum.from(this.bid.status)
        .equals(BidStatusEnum.STATUS_PROPOSAL_SENT);
    },
    showCommissionButton() {
      return BidStatusEnum.from(this.bid.status)
        .in(BidStatusEnum.STATUS_RELEASED, BidStatusEnum.STATUS_CLOSED, BidStatusEnum.STATUS_WAITING_SIGNING);
    },
    showReturnToProposalSent() {
      return this.bid.status === BidStatusEnum.STATUS_PROPOSAL_ACCEPTED.id
        && (this.bid.contract_type === CONTRACT_TYPES_LIST.PUBLIC.id || this.bid.contract_type === CONTRACT_TYPES_LIST.CONTRACT_TYPE_KG.id)
        && this.integrationSettings.return_to_proposal_sent === true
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
    // todo если понадобится реализация для какого-то другого банка, то вынести в настройки банка
    showRefreshAutogeneratedDocumentsBlock() {
      return this.$store.getters['user/isAdmin'] && this.bid.bank_slug === BankSlugsEnum.BANK_QIWI.slug;
    }
  },
  created() {
    this.signService = SignServiceFactory(this.$store, this.ecp);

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

    this.prepareEcpEvents();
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
    prepareEcpEvents() {
      this.ecp.getEcpListComponent().$on('sign', this.signAndAcceptOffer);
    },
    confirmSign() {
      confirmModal.show({
        title: 'Подписание',
        message: 'Подписать документы и передать заявку в банк?',
        confirmHandler: () => {
          confirmModal.hide();
          this.handleSigning();
        }
      })
    },
    async handleSigning() {
      try {
        this.$loader.show();
        await this.chooseCertificate();
      } catch (e) {
        console.error(e);
        this.$toast.error('В процессе скоринга произошла ошибка');
      }
      this.$loader.hide();
    },
    async chooseCertificate() {
      this.$loader.show();
      await this.ecp.showCertificates();
      this.$loader.hide();
    },
    async signAndAcceptOffer() {
      this.$loader.show();
      try {
        const data = await this.signDocuments();
        await this.saveSignedDocuments(data)
        await this.uploadDocumentsToBank();
        // Проверка проводится после подписания и загрузки документов в банк, тк для проверок может потребоваться подписанная анкета
        await this.handleBidCheck();
        await this.acceptOffer(data);
        await this.loadOfferPackage();
        this.$toast.success('Заявка передана в банк');
      } catch (e) {
        if (typeof e !== 'string') {
          this.$toast.error('Произошла ошибка');
        }
        console.error(e);
      }
      this.$loader.hide();
    },

    confirmOfferWithoutSignature() {
      let message = 'Принять предложение и направить заявку в банк?'
      if (this.isMultiBid) {
        message = 'Принять предложение и направить все заявки группы, находящиеся в статусе Согласование, в банк?'
      }
      return ConfirmModal.show({
        title: 'Принятие предложения',
        message,
        confirmText: 'Да, сменить статус',
        declineText: 'Нет',
        confirmHandler: () => {
          ConfirmModal.hide();
          this.acceptOfferWithoutSignature();
        }
      });
    },

    async acceptOfferWithoutSignature() {
      this.$loader.show();
      try {
        await this.handleBidCheck();
        const status = await ApiBidService.acceptOffer(this.bid.id);
        this.$store.commit('bid/setBidStatus', status);
        this.$toast.success('Заявка передана в банк');
      } catch (e) {
        if (typeof e !== 'string') {
          this.$toast.error('Произошла ошибка');
        }
        console.error(e);
      }
      this.$loader.hide();
    },

    async handleBidCheck() {
      if (!this.shouldCheckCreditHistory) {
        return Promise.resolve();
      }

      const result = await ApiCreditHistoryService.checkAuto(this.bid.id);

      // Если клиент не прошел проверку по Кредитной Истории
      if (!result.success) {
        this.$store.commit('bid/setBidStatus', result.status);
        this.bid.auto_offer = result.auto_offer;
        this.$toast.warning('Отрицательная кредитная история');

        this.pageService.gotoLastAllowedPage(this.$router);

        return Promise.reject('Клиент не прошел проверку Кредитной Истории');
      }

      return Promise.resolve();
    },
    async signDocuments() {

      if (this.shouldRefreshAnketa && this.$store.getters['bid/bankConfig'].anketaSource === AnketaSourceEnum.YOROBOT.getId()) {
        await ApiDocumentsService.refreshAnketa(this.bid.id);
      }

      const certificate = this.ecp.getSelectedCertificate();

      const documents = [];

      const offerDocuments = await ApiEcpService.getOfferDocumentsForSigning(this.bid.id);

      for (const document of offerDocuments) {
        document.signature = await this.signService.signOfferDocument(certificate.thumbprint, document.ecpHash);
        documents.push(document);
      }

      return {certificate, documents: documents};
    },

    async acceptOffer(documents) {
      const status = await ApiBidService.acceptOfferWithSignature(this.bid.id, documents);
      this.$store.commit('bid/setBidStatus', status);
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
    handleSignLinkCopy() {
      this.$loader.show();

      return ApiBidService.linkPreCheck(this.bid.id)
        .then(() => {
          this.loadBid(this.bid.id);
          return ApiBidService.getClientSigningHash(this.bid.id, {page: this.$route.name})
            .then(({link}) => {
              this.signing.link = link;
            })
            .catch(e => {
              console.error(e);
              this.$toast.error('Произошла ошибка');
            })
            .finally(() => this.$loader.hide());
        })
        .catch(e => {
          console.error(e);
          let errors = e.errors.errors ?? [];
          this.$toast.error(errors.length !== 0 ? errors.join(';') : 'Произошла ошибка');
        })
        .finally(() => this.$loader.hide());
    },

    /**
     * Изменить согласие на обработку ПДн
     */
    consentReceivedOnChange() {
      if (this.disabledConsentPersonalData) {
        return;
      }
      ApiBidServiceV1.updateFieldBid({
        field: 'consent_received',
        fieldValue: this.bid.extended.consent_received,
        bidId: this.bid.id
      }).then(() => {
        this.$toast.success(this.bid.extended.consent_received ? 'Согласие получено' : 'Согласие отозвано');
      });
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
    saveSignedDocuments(data) {
      return ApiEcpService.saveSignedOfferDocuments(this.bid.id, data);
    },
    uploadDocumentsToBank() {
      return ApiDocumentsService.uploadDocumentsToBank(this.bid.id);
    },
    /**
     * Отправить на Согласование из статуса Принято
     */
    returnToProposalSent() {
      if (this.bid.status !== BidStatusEnum.STATUS_PROPOSAL_ACCEPTED.id) {
        return;
      }
      return ConfirmModal.show({
        title: 'Смена статуса заявки',
        message: 'Вы уверены, что хотите вернуть заявку на Одобрено?',
        confirmText: 'Да, вернуть',
        declineText: 'Отмена',
        confirmHandler: () => {
          ConfirmModal.hide();
          this.$loader.show();

          ApiBidService.returnForApproval(this.bid)
            .then((status) => {
              this.$store.commit('bid/setBidStatus', status);
              this.$toast.success('Успешно');
            })
            .catch(() => {
              this.$toast.error('Произошла ошибка');
            })
            .finally(() => {
              this.$loader.hide();
            })
        }
      });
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
    reloadOffersDocumentsFromBank() {
      return ApiDocumentsService.reloadOffersDocumentsFromBank(this.bid.id);
    },

    // todo вынести отдельно, дубль в ClientDocuments.vue
    showRefreshAutogeneratedDocumentsModal() {
      let message = 'Вы уверены?';
      return ConfirmModal.show({
        title: 'Обновление автогенерируемых документов',
        message,
        confirmText: 'Да',
        confirmHandler: async () => {
          ConfirmModal.hide();
          await this.reloadAutogeneratedDocumentsFromBank();
        }
      });
    },

    // todo вынести отдельно, дубль в ClientDocuments.vue
    async reloadAutogeneratedDocumentsFromBank() {
      this.$loader.show();
      await ApiDocumentsService.reloadAutogeneratedDocumentsFromBank(this.bid.id).then(() => {
        this.loadPackage(this.bid.id);
        this.$toast.success('Успешно');
      }).catch((e) => {
        this.$toast.error('Произошла ошибка: ' + e);
      });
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
