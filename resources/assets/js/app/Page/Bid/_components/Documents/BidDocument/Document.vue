<template>
  <div class="box mt-4 p-4" :class="boxClass">
    <div class="flex justify-space-between flex-col sm:flex-row">
      <div>
        <div class="flex items-center">
          <div v-if="document.comment" v-tooltip="document.comment" class="comment-info">
            <svg-chat class="text-warning mr-2"/>
          </div>
          <div v-html="title"
               class="text-sm sm:text-base"
               :class="titleClass"
               v-tooltip="titleTooltip"
          >
          </div>
        </div>
        <div
          v-if="document.description"
          v-html="document.description"
          class="text-sm text-gray-700 mt-2"
          :class="titleClass"
        >
        </div>
      </div>
      <div class="flex mr-2 mt-4 sm:mt-0">
        <yo-file
          v-if="isEditable && document.canUpload"
          @input="input"
          label="Загрузить"
          :multiple="false"
          :classList="uploadButtonClass"
        />
        <yo-button
          v-if="isEditable && document.canGenerate"
          @click="generate"
          label="Генерировать"
          class-list="btn-outline-primary mr-2"
          class="ml-2"
        />
        <yo-button
          v-if="document.uploaded"
          :href="`/api/documents/${document.id}/download?t=${Date.now()}`"
          label="Скачать"
          class-list="btn-outline-primary ml-2 nowrap"
        >
          <template #before-icon>
            <svg-download class="lucide w-4 h-4 mr-3"/>
          </template>
        </yo-button>
        <yo-button
          v-if="document.uploaded && isEditable && document.canDelete"
          @click="removeConfirm"
          label="Удалить"
          class-list="btn-outline-primary ml-2"
        />
        <individual-document v-if="document.isIndividual" :document="document"/>
      </div>
    </div>
  </div>
</template>

<script>
import YoFile from "@app/components/_ui/YoFile.vue";
import YoButton from "@app/components/_ui/YoButton.vue";
import SvgChat from "@app/components/svg/SvgChat.vue";
import SvgDownload from "@app/components/svg/SvgDownload.vue";
import BidDocumentService from "@/js/api/Document/BidDocumentService";
import {handleRequestException} from "@app/util/helper";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import IndividualDocument from "@app/Page/Bid/_components/Documents/BidDocument/IndividualDocument.vue";

export default {
  name: "Document",
  components: {
    IndividualDocument,
    SvgDownload, SvgChat, YoButton, YoFile
  },
  props: {
    document: {
      required: true,
      type: Object,
    },
    isEditable: {
      required: false,
      default: true,
    },
  },
  computed: {
    isDanger() {
      return !this.document.uploaded
        && this.document.isRequired
        && this.document.canUpload;
    },
    title() {
      if (!this.document.isRequired) {
        return this.document.title;
      }
      return this.document.title + (this.document.uploaded ? ' *' : ' <b>*</b>');
    },
    boxClass() {
      return {
        'box-danger': this.isDanger
      };
    },
    titleClass() {
      return {
        'text-danger': this.isDanger
      };
    },
    titleTooltip() {
      if (this.isDanger) {
        return {
          content: 'Документ обязателен к загрузке'
        };
      }
      return {
        content: this.document.title,
        html: true
      };
    },
    uploadButtonClass() {
      if (this.isDanger) {
        return 'btn btn-primary';
      }
      return '';
    },
  },
  methods: {
    async input(files) {
      files = !files.length ? [files] : files;
      this.$loader.show();
      try {
        const result = await BidDocumentService.upload(this.document.id, files);
        this.$toast.success('Файл загружен');
        this.document = {...this.document, ...result};
        this.$emit('upload', this.document);
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      this.$loader.hide();
    },
    async generate() {
      const result = await BidDocumentService.generate(this.document.id);
      this.$toast.success('Документ успешно сгенерирован');
      this.document = {...this.document, ...result};
      this.$emit('generate', this.document);
    },
    async removeConfirm() {
      const isMultiple = (this.document.files.length > 1);
      ConfirmModal.show({
        title: isMultiple ? 'Удаление файлов'
          : 'Удаление файла',
        message: isMultiple ? 'Вы уверены, что хотите удалить все прикрепленные файлы?'
          : 'Вы уверены, что хотите удалить файл документа?',
        confirmText: 'Да',
        confirmHandler: () => {
          this.remove(isMultiple);
          ConfirmModal.hide();
        }
      });
    },
    async remove(isMultiple) {
      this.$loader.show();
      try {
        const result = await BidDocumentService.remove(this.document.id);
        this.$toast.success(isMultiple ? 'Файлы документа успешно удалены'
          : 'Файл документа успешно удален');
        this.document = {...this.document, ...result};
        this.$emit('remove', this.document);
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      this.$loader.hide();
    },
  }
}
</script>

