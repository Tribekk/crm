<template>
  <div>
    <template v-if="hasDocuments">
      <div v-for="document in packages.questionnaire" :key="`${document.name}.${document.bidId}`" class="row">
        <div class="col-12">
          <document-wrapper
            @input="files => upload(document, files[0])"
            @generate="generateDocument"
            :bid-id="bid.id"
            :document="document"
            :is-editable="canEditDocument(document)"
            :has-errors="documentHasErrors(document)"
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
import ApiBidServiceV1 from "@/js/api/BidService";
import ValidationService from "@app/service/Bid/Validation/ValidationService";
import BidSaveMixin from '@app/modules/Client/Bid/mixins/bid-save';
import DocumentWrapper from "@app/Page/Bid/Show/Manager/Documents/DocumentWrapper/DocumentWrapper.vue";
import PageService from "@app/service/Page/PageService";
import {AnketaSourceEnum, BidStatusEnum} from "@/js/api/Enums/EnumList";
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
      loadPackage: 'bid/loadQuestionnairePackage',
      loadBid: 'bid/loadBid',
      loadQuestionnaireFields: 'bid/loadQuestionnaireFields',
      revalidateQuestionnaire: 'bid/revalidateQuestionnaire',
    }),

    async upload(document, file) {
      this.$loader.show();
      document.loading = true;
      try {
        await ApiDocumentsService.uploadQuestionnaireDocument(this.bid.id, document, file);
        await this.loadPackage(this.bid.id);

        this.$store.commit('bid/resetBackendValidationErrorFor', {
          sectionName: 'anketa_documents',
          fieldName: document.name
        });
        await this.revalidateQuestionnaire(this.currentBankSlugs, this.$route.name, 0);
        this.$toast.success('Успешно');
        document.loading = false;
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      document.loading = false;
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
        await this.loadPackage(this.bid.id);
        this.$toast.success('Документ сгенерирован');
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },

    canEditDocument(document) {
      // для банков робота нельзя обновлять принятые файлы на Доработке и Согласовании
      if (this.$store.getters['bid/bankConfig'].anketaSource === AnketaSourceEnum.YOROBOT.getId()) {
        if (!document.comment && document.uploaded && BidStatusEnum.from(this.bid.status).in(BidStatusEnum.STATUS_RETURNED_TO_REWORK, BidStatusEnum.STATUS_PROPOSAL_SENT)) {
          return false;
        }
      }
      return this.canEditDocuments
    },
  }
}
</script>
<style>
</style>
