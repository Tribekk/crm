<template>
  <div>
    <h3 class="dynamic-list-title">Дополнительные документы для банка</h3>
    <div
      v-for="document in documentList"
      :key="document.name"
      class="row"
    >
      <div class="col-12">
        <document-wrapper
          @input="files => uploadDocument(files[0], document)"
          @delete="confirmDeleteDocument"
          :bid-id="bid.id"
          :document="document"
          :is-editable="canEditDocuments"
          :is-deletable="true"
        />
      </div>
    </div>
    <div
      v-if="shouldDisplayAddButton"
      class="row"
    >
      <div class="col-12 mt-3">
        <yo-file
          @input="file => uploadDocument(file, {})"
          label="Добавить документ"
        />
      </div>
    </div>
  </div>
</template>

<script>
import {mapActions, mapGetters} from "vuex";
import DocumentWrapper from "@app/modules/Client/Bid/New/Documents/DocumentWrapper/DocumentWrapper.vue";
import YoFile from "@app/components/_ui/YoFile.vue";
import ApiDocumentsService from "@/js/api/Bid/DocumentsService";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import {BidStatusEnum} from "@/js/api/Enums/EnumList";
import {handleRequestException} from "@app/util/helper";

export default {
  name: "DynamicList",
  components: {YoFile, DocumentWrapper},
  data() {
    return {
      maxFilesCount: 100,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      packages: 'bid/packages',
      canEditDocuments: 'bid/canEditDocuments',
    }),

    documentList() {
      return this.packages.dynamicAdditionalQuestionnaire;
    },

    shouldDisplayAddButton() {
      const status = BidStatusEnum.from(this.bid.status);
      if (!status.in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
        return false;
      }
      // TODO: пока хардкод.
      return this.documentList.length < this.maxFilesCount;
    },
  },
  methods: {
    ...mapActions({loadPackages: 'bid/loadQuestionnairePackage'}),

    async uploadDocument(file, document) {
      this.$loader.show();
      try {
        await ApiDocumentsService.uploadQuestionnaireDynamicDocument(this.bid.id, file, document);
        await this.loadPackages(this.bid.id);
        this.$toast.success('Документ успешно загружен');
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      this.$loader.hide();
    },
    confirmDeleteDocument(document) {
      return ConfirmModal.show({
        title: 'Удаление документа',
        message: 'Удалить документ ' + document.title + '?',
        declineText: 'Нет',
        confirmText: 'Да',
        confirmHandler: () => {
          ConfirmModal.hide();
          this.deleteDocument(document);
        }
      });
    },
    async deleteDocument(document) {
      this.$loader.show();
      try {
        await ApiDocumentsService.deleteQuestionnaireDynamicDocument(this.bid.id, document);
        await this.loadPackages(this.bid.id);
        this.$toast.success('Документ успешно удален');
      } catch (e) {
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    }
  }
}
</script>
<style scoped>
.dynamic-list-title {
  font-size: 1.5em;
}
</style>
