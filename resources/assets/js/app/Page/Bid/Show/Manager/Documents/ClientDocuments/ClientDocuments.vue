<template>
  <div>
    <template v-if="hasDocuments">
      <div v-for="(document, i) in packages.questionnaire" :key="`${document.name}.${document.bidId}`" class="row">
        <div class="col-12">
          <document-wrapper
            @input="files => questionnaireUpload(i, files[0])"
            @generate="generateDocument"
            :bid-id="bid.id"
            :document="document"
            :is-editable="canEditDocuments"
            :has-errors="documentHasErrors(document)"
          >
          </document-wrapper>
        </div>
      </div>
      <div v-for="(document, i) in packages.offer" :key="`${document.name}.${document.bidId}`" class="row">
        <div class="col-12">
          <document-wrapper
            @input="files => offerUpload(i, files[0])"
            @generate="generateDocument"
            :bid-id="bid.id"
            :document="document"
            :is-editable="canEditOfferDocuments"
          >
          </document-wrapper>
        </div>
      </div>
      <div v-for="(document, i) in packages.issue" :key="`${document.name}.${document.bidId}`" class="row">
        <div class="col-12">
          <document-wrapper
            @input="files => issueUpload(i, files[0])"
            @generate="generateDocument"
            :bid-id="bid.id"
            :document="document"
            :is-editable="canEditIssueDocuments"
          >
          </document-wrapper>
        </div>
      </div>

      <div class="flex mt-4 flex-col sm:flex-row">
        <div class="flex mt-4 flex-col sm:flex-row gap-2">
          <yo-button
            v-if="shouldShowCommentButton"
            @click="showAddCommentModal"
            label="Добавить комментарий"
            class-list="btn-primary w-100 sm:w-auto"
          />
        </div>
        <scoring-errors
          v-if="hasScoringErrors"
          :errors="scoringErrors"
          class="mt-5"
        />
      </div>

      <save-button class="mt-3"/>
    </template>
    <template v-else>
      Не удалось получить список документов от банка
    </template>

  </div>
</template>

<script>
import {mapGetters, mapActions} from "vuex";
import _ from 'lodash';
import confirmModal from '@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue';
import promptModal from '@app/components/_ui/Modals/PromptModal/PromptModal.vue';
import ApiDocumentsService from "@/js/api/Bid/DocumentsService";
import ApiBidService from "@/js/api/Bid/BidService";
import ValidationService from "@app/service/Bid/Validation/ValidationService";
import BidSaveMixin from '@app/modules/Client/Bid/mixins/bid-save';
import DocumentWrapper from "@app/Page/Bid/Show/Manager/Documents/DocumentWrapper/DocumentWrapper.vue";
import PageService from "@app/service/Page/PageService";
import {BidStatusEnum} from "@/js/api/Enums/EnumList";
import YoButton from "@app/components/_ui/YoButton.vue";
import {isMobile} from "mobile-device-detect";
import {handleRequestException} from "@app/util/helper";
import {CertificateService} from "@app/service/Bid/CertificateService";
import ScoringErrors from "@app/Page/Bid/Show/Manager/Documents/ClientDocuments/ScoringErrors/ScoringErrors.vue";
import SaveButton from "@app/Page/Bid/Show/Manager/_components/Controls.vue";

export default {
  name: "ClientDocuments",
  components: {
    SaveButton,
    ScoringErrors,
    YoButton,
    DocumentWrapper,
  },
  mixins: [BidSaveMixin],
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isMultiBankMasterBid: 'bid/isMultiBankMasterBid',
      isEditable: 'bid/isEditable',
      canEditDocuments: 'bid/canEditDocuments',
      packages: 'bid/packages',
      validationErrors: 'bid/validationErrors',
      integrationSettings: 'bid/integrationSettings',
    }),
    isMobile() {
      return isMobile;
    },
    isMultiBid() {
      return !!this.bid.multibid_group;
    },
    isMultiBank() {
      return this.isMultiBankMasterBid;
    },
    hasDocuments() {
      return !_.isEmpty(this.packages.questionnaire);
    },
    hasErrors() {
      return !_.isEmpty(this.validationErrors);
    },
    shouldShowCommentButton() {
      if (!this.$store.getters['user/isAgent']) {
        return false;
      }
      return this.isEditable;
    },
    currentBankSlugs() {
      return this.bid.selected_banks;
    },
    hasScoringErrors() {
      return this.scoringErrors.length > 0;
    },
    canEditOfferDocuments() {
      return BidStatusEnum.from(this.bid.status).in(
        BidStatusEnum.STATUS_PASSED_TO_BANK,
        BidStatusEnum.STATUS_REVIEW,
        BidStatusEnum.STATUS_PROPOSAL_PREPARATION,
      );
    },
    canEditIssueDocuments() {
      return BidStatusEnum.from(this.bid.status).in(
        BidStatusEnum.STATUS_PROPOSAL_ACCEPTED,
        BidStatusEnum.STATUS_RELEASED,
      );
    },
  },
  data() {
    return {
      confirmModal,
      validationService: new ValidationService(this.$store),
      scoringErrors: [],
      pageService: new PageService(this.$store),
    }
  },
  mounted() {
    this.revalidateQuestionnaire(this.currentBankSlugs);
  },
  methods: {
    ...mapActions({
      loadBalancesFields: 'bid/loadBalancesFields',
      loadQuestionnairePackage: 'bid/loadQuestionnairePackage',
      loadBid: 'bid/loadBid',
      loadQuestionnaireFields: 'bid/loadQuestionnaireFields',
      revalidateQuestionnaire: 'bid/revalidateQuestionnaire',
    }),

    async questionnaireUpload(i, file) {
      let document = this.packages.questionnaire[i];
      this.$loader.show();
      document.loading = true;
      this.packages.questionnaire.splice(i, 1, document);
      try {
        const result = await ApiDocumentsService.uploadDocument(this.bid.id, document, file);
        this.$store.commit('bid/resetBackendValidationErrorFor', {
          sectionName: 'anketa_documents',
          fieldName: document.name
        });
        await this.revalidateQuestionnaire(this.currentBankSlugs, this.$route.name, 0);
        this.$toast.success('Успешно');
        document = {...document, ...result};
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      document.loading = false;
      this.packages.questionnaire.splice(i, 1, document);
      this.$loader.hide();
    },

    async offerUpload(i, file) {
      let document = this.packages.offer[i];
      document.loading = true;
      this.packages.offer.splice(i, 1, document);
      try {
        const result = await ApiDocumentsService.uploadDocument(this.bid.id, document, file);
        this.$toast.success('Успешно');
        document = {...document, ...result};
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      document.loading = false;
      this.packages.offer.splice(i, 1, document);
      this.$loader.hide();
    },

    async issueUpload(i, file) {
      let document = this.packages.issue[i];
      document.loading = true;
      this.packages.issue.splice(i, 1, document);
      try {
        const result = await ApiDocumentsService.uploadDocument(this.bid.id, document, file);
        this.$toast.success('Успешно');
        document = {...document, ...result};
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      document.loading = false;
      this.packages.issue.splice(i, 1, document);
      this.$loader.hide();
    },

    showAddCommentModal() {
      return promptModal.show({
        title: 'Добавить комментарий',
        placeholder: 'Введите текст комментария',
        confirmText: 'Отправить',
        initialText: this.bid.extended.agent_comment,
        confirmHandler: async comment => {
          await this.addComment(comment);
          promptModal.hide();
        },
      });
    },

    addComment(comment) {
      this.$loader.show();
      return ApiBidService.addAgentComment(this.bid.id, {comment})
        .then(() => {
          this.$store.commit('bid/fillValueByPath', {path: 'bid.extended.agent_comment', value: comment});
          this.$toast.success('Успешно');
        })
        .catch(e => {
          console.error(e);
          this.$toast.errors('Произошла ошибка');
        })
        .finally(() => this.$loader.hide())
    },

    documentHasErrors(document) {
      return !_.isEmpty(this.validationErrors.anketa_documents?.[document.name]);
    },

    async generateDocument(document) {
      this.$loader.show();
      try {
        const bidId = document.bidId || this.bid.id;
        await ApiDocumentsService.generateDocument(bidId, document.name);
        await this.loadQuestionnairePackage(this.bid.id);
        this.$toast.success('Документ сгенерирован');
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },
  }
}
</script>
