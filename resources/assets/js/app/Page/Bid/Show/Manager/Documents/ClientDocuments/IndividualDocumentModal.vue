<template>
  <modal id="individual-document-modal" ref="individualDocumentModal">
    <template v-slot:title>
      Запрос документа
    </template>
    <template v-slot:body>
      <div class="row form-group">
        <div class="col-12">
          <multiselect
            v-model="document"
            placeholder="Документ"
            label="title"
            trackBy="name"
            :options="questionnaireDocumentEnums"
            :multiple="false"
            :taggable="true"
            :show-labels="false"
            class="full"
            @input="item => documentChange(item)"
          />
        </div>
        <div class="col-12 mt-4">
          <yo-input
            v-model="individualDocument.title"
            label="Наименование"
          />
        </div>
        <div class="col-12 mt-4">
          <yo-input
            v-model="individualDocument.description"
            label="Описание"
          />
        </div>
      </div>
    </template>
    <template v-slot:footer>
      <button @click="apply" :disabled="!individualDocument.name" class="btn _sm btn-primary mr-2">
        Запросить документ
      </button>
      <button @click="hide" class="btn _sm _primary">
        Отмена
      </button>
    </template>
  </modal>
</template>

<script>
import {mapGetters} from "vuex";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import Multiselect from 'vue-multiselect';
import BidIndividualDocumentService from "@/js/api/Document/BidIndividualDocumentService";
import YoSelect from "@app/components/_ui/YoSelect.vue";

export default {
  name: "IndividualDocumentModal",
  components: {
    YoSelect,
    Multiselect,
    Modal,
  },
  data() {
    return {
      questionnaireDocumentEnums: [],
      document: {},
      individualDocument: {
        name: null,
        title: null,
        description: null,
      },
    };
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
  },
  methods: {
    async get() {
      if (this.questionnaireDocumentEnums.length !== 0) {
        return;
      }
      this.questionnaireDocumentEnums = await BidIndividualDocumentService.getEnums();
    },
    documentChange(document) {
      this.individualDocument = {...document};
    },
    async apply() {
      if (!this.individualDocument.name) {
        return;
      }
      const document = await BidIndividualDocumentService.create(this.bid.id, this.individualDocument);
      if (!document) {
        this.$toast.warning('Документ уже существует с списке запрашиваемых документов');
      } else {
        this.$store.commit('bid/addDocument', {
          package: document.type, document
        });
        this.$toast.success('Документ успешно запрошен');
      }

      this.hide();
    },
    reset() {
      this.document = {};
      this.individualDocument = {
        name: null,
        title: null,
        description: null,
      };
    },
    show() {
      this.get();
      this.$refs.individualDocumentModal.show()
    },
    hide() {
      this.reset();
      this.$refs.individualDocumentModal.hide()
    },
  },
}
</script>
