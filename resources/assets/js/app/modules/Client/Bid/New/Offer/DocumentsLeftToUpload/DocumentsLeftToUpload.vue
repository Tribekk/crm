<template>
  <div v-if="showList">
    <h4 class="font-medium text-xl mt-6">
      Необходимо загрузить
    </h4>
    <div v-for="document in filteredList" :key="document.name" class="row">
      <div class="col-12">
        <document-wrapper
          @input="files => upload(document, files[0])"
          @generate="generate"
          :bid-id="bid.id"
          :document="document"
          :is-editable="isEditable(document)"
        />
      </div>
    </div>
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import ApiDocumentsService from "@/js/api/Bid/DocumentsService";
import DocumentWrapper from "@app/modules/Client/Bid/New/Documents/DocumentWrapper/DocumentWrapper.vue";

export default {
  name: "DocumentsLeftToUpload",
  components: {DocumentWrapper},
  props: {
    documents: {
      required: true,
      type: Array,
    },
    reload: {
      required: true,
      type: Function,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
    showList() {
      return this.filteredList.length > 0;
    },
    filteredList() {
      const filter = document => document.name !== 'doc_anketa';
      return this.documents.filter(filter);
    },
  },
  methods: {
    async upload(document, file) {
      this.$loader.show();
      try {
        await ApiDocumentsService.uploadQuestionnaireDocument(this.bid.id, document, file);
        await this.reload();
        this.$toast.success('Успешно');
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();

    },
    isEditable(document) {
      if (document.name === 'doc_anketa' && !document.comment) {
        return false;
      }
      return true;
    },
    showDocument(document) {
      return document.name !== 'doc_anketa';
    },
    generate(document) {
      this.$emit('generate', document);
    },
  }
}
</script>
