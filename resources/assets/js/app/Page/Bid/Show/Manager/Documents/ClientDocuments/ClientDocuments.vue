<template>
  <div>
    <template v-if="hasDocuments">
      <!-- Документы клиента -->
      <accordion
        :state="sectionQuestionnaireState"
        title="Документы клиента"
        :isExpanded="true"
      >
        <div v-for="(document, i) in packages.questionnaire" :key="`${document.id}`" class="row">
          <div class="col-12">
            <document :document="document"/>
          </div>
        </div>
        <div class="row mt-4">
          <div class="col-12 text-right">
            <yo-button
              @click="$refs.individualDocumentModal.show()"
              label="Запросить документ"
              class-list="btn-primary w-100 sm:w-auto"
            />
          </div>
        </div>
      </accordion>
      <!-- Документы предложения -->
      <accordion
        :state="sectionOfferState"
        title="Документы предложения"
      >
        <div v-for="(document, i) in packages.offer" :key="`${document.name}.${document.bidId}`" class="row">
          <div class="col-12">
            <document :document="document"/>
          </div>
        </div>
      </accordion>
      <!-- Документы гарантии -->
      <accordion
        :state="sectionIssueState"
        title="Документы гарантии"
      >
        <div v-for="(document, i) in packages.issue" :key="`${document.name}.${document.bidId}`" class="row">
          <div class="col-12">
            <document :document="document"/>
          </div>
        </div>
      </accordion>
    </template>
    <template v-else>
      <div class="alert alert-warning">
        Не удалось получить список документов
      </div>
    </template>
    <individual-document-modal ref="individualDocumentModal" />
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import _ from 'lodash';
import BidSaveMixin from '@app/modules/Client/Bid/mixins/bid-save';
import Document from "@app/Page/Bid/_components/Documents/BidDocument";
import YoButton from "@app/components/_ui/YoButton.vue";
import SaveButton from "@app/Page/Bid/Show/Manager/_components/Controls.vue";
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import IndividualDocumentModal from "@app/Page/Bid/Show/Manager/Documents/ClientDocuments/IndividualDocumentModal.vue";

export default {
  name: "ClientDocuments",
  components: {
    IndividualDocumentModal,
    Accordion,
    SaveButton,
    YoButton,
    Document,
  },
  mixins: [BidSaveMixin],
  data() {
    return {
      sectionQuestionnaireState: true,
      sectionOfferState: true,
      sectionIssueState: true,
    };
  },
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
}
</script>
