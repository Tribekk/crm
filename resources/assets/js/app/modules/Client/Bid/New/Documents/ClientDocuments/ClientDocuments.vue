<template>
  <div>
    <template v-if="hasDocuments">
      <div v-for="(document, i) in packages.questionnaire" :key="`${document.id}`" class="row">
        <div class="col-12">
          <document :document="document"/>
        </div>
      </div>
    </template>
    <template v-else>
      Не удалось получить список документов
    </template>
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import _ from 'lodash';
import Document from "@app/Page/Bid/_components/Documents/BidDocument";

export default {
  name: "ClientDocuments",
  components: {
    Document,
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isEditable: 'bid/isEditable',
      packages: 'bid/packages',
      validationErrors: 'bid/validationErrors',
      integrationSettings: 'bid/integrationSettings',
    }),
    hasDocuments() {
      return !_.isEmpty(this.packages.questionnaire);
    },
    hasErrors() {
      return !_.isEmpty(this.validationErrors);
    },
  },
}
</script>
