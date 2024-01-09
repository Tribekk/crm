<template>
  <div>
    <template v-if="hasDocuments">
      <div v-for="(document, i) in packages.questionnaire" :key="`${document.id}`" class="row">
        <div class="col-12">
          <document :document="document"/>
        </div>
      </div>
      <div v-for="(document, i) in packages.offer" :key="`${document.name}.${document.bidId}`" class="row">
        <div class="col-12">
          <document :document="document"/>
        </div>
      </div>
      <div v-for="(document, i) in packages.issue" :key="`${document.name}.${document.bidId}`" class="row">
        <div class="col-12">
          <document :document="document"/>
        </div>
      </div>
    </template>
    <template v-else>
      <div class="alert alert-warning">
        Не удалось получить список документов
      </div>
    </template>

  </div>
</template>

<script>
import {mapGetters} from "vuex";
import _ from 'lodash';
import ApiBidDocumentService from "@/js/api/Document/BidDocumentService";
import BidSaveMixin from '@app/modules/Client/Bid/mixins/bid-save';
import DocumentWrapper from "@app/Page/Bid/_components/Documents/DocumentWrapper/DocumentWrapper.vue";
import Document from "@app/Page/Bid/_components/Documents/BidDocument";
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
    Document,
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
  }
}
</script>
