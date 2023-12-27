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
          >
          </document-wrapper>
        </div>
      </div>

      <save-button class="mt-3"/>
    </template>
    <template v-else>
      <div class="alert alert-warning">
        Не удалось получить список документов
      </div>
    </template>

  </div>
</template>

<script>
import {mapGetters, mapActions} from "vuex";
import _ from 'lodash';
import ApiDocumentsService from "@/js/api/Bid/DocumentsService";
import ValidationService from "@app/service/Bid/Validation/ValidationService";
import BidSaveMixin from '@app/modules/Client/Bid/mixins/bid-save';
import DocumentWrapper from "@app/Page/Bid/Show/Manager/Documents/DocumentWrapper/DocumentWrapper.vue";
import PageService from "@app/service/Page/PageService";
import YoButton from "@app/components/_ui/YoButton.vue";
import {handleRequestException} from "@app/util/helper";
import {CertificateService} from "@app/service/Bid/CertificateService";
import SaveButton from "@app/Page/Bid/Show/Manager/_components/Controls.vue";

export default {
  name: "ClientDocuments",
  components: {
    SaveButton,
    YoButton,
    DocumentWrapper,
  },
  mixins: [BidSaveMixin],
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      packages: 'bid/packages',
      validationErrors: 'bid/validationErrors',
      integrationSettings: 'bid/integrationSettings',
    }),
    hasDocuments() {
      return !_.isEmpty(this.packages.questionnaire)
        || !_.isEmpty(this.packages.offer)
        || !_.isEmpty(this.packages.issue);
    },
  },
  methods: {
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

    async generateDocument(document) {
      this.$loader.show();
      try {
        const bidId = document.bidId || this.bid.id;
        await ApiDocumentsService.generateDocument(bidId, document.name);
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
