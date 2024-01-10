<template>
  <div>
    <template v-if="hasDocuments">
      <div v-for="(document, i) in packages.questionnaire" :key="`${document.id}`" class="row">
        <div class="col-12">
          <document :document="document"/>
        </div>
      </div>
      <save-button class="mt-3"/>
    </template>
    <template v-else>
      Не удалось получить список документов
    </template>
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import _ from 'lodash';
import SaveButton from "@app/modules/Client/Bid/New/_components/Controls.vue";
import Document from "@app/Page/Bid/_components/Documents/BidDocument";

export default {
  name: "ClientDocuments",
  components: {
    SaveButton,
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
