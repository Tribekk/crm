<template>
  <div class="box mt-4 p-4" :class="boxClass">
    <div class="flex justify-space-between flex-col sm:flex-row">
      <div>
        <div class="flex items-center">
          <div v-if="value.comment" v-tooltip="value.comment" class="comment-info">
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
          v-if="value.description"
          v-html="value.description"
          class="text-sm text-gray-700 mt-2"
          :class="titleClass"
        >
        </div>
      </div>
      <div class="flex mr-2 mt-4 sm:mt-0">
        <yo-file
          v-if="isEditable && value.canUpload"
          @input="input"
          label="Загрузить"
          :multiple="false"
          :classList="uploadButtonClass"
        />
        <yo-button
          v-if="isEditable && value.canGenerate"
          @click="generate"
          label="Генерировать"
          class-list="btn-outline-primary mr-2"
          class="ml-2"
        />
        <yo-button
          v-if="value.uploaded"
          :href="downloadUrl"
          label="Скачать"
          class-list="btn-outline-primary ml-2 nowrap"
        >
          <template #before-icon>
            <svg-download class="lucide w-4 h-4 mr-3"/>
          </template>
        </yo-button>
        <yo-button
          v-if="value.uploaded && isEditable && value.canDelete"
          @click="removeConfirm"
          label="Удалить"
          class-list="btn-outline-primary ml-2"
        />
        <individual-document v-if="showIndividualDocument" :value="value"/>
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
    value: {
      required: true,
      type: Object,
    },
    isEditable: {
      required: false,
      default: true,
    },
    package: {
      required: false,
      default: null,
    },
  },
  computed: {
    showIndividualDocument() {
      return this.$store.getters['user/isEmployee']
        && this.value.isIndividual;
    },
    isDanger() {
      return !this.value.uploaded
        && this.value.isRequired
        && this.value.canUpload;
    },
    title() {
      if (!this.value.isRequired) {
        return this.value.title;
      }
      return this.value.title + (this.value.uploaded ? ' *' : ' <b>*</b>');
    },
    boxClass() {
      return {
        'box-danger': this.isDanger
      };
    },
    downloadUrl() {
      return !!this.package
        ? `/api/documents/${this.package}/${this.value.id}/download?t=${Date.now()}`
        : `/api/documents/${this.value.id}/download?t=${Date.now()}`;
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
        content: this.value.title,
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
        const document = await BidDocumentService.upload(this.value.id, files, this.package);
        this.$toast.success('Файл загружен');
        this.update(document);
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      this.$loader.hide();
    },
    async generate() {
      const document = await BidDocumentService.generate(this.value.id, this.package);
      this.$toast.success('Документ успешно сгенерирован');
      this.update(document);
    },
    async removeConfirm() {
      const isMultiple = (this.value.files.length > 1);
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
        const document = await BidDocumentService.remove(this.value.id, this.package);
        this.$toast.success(isMultiple ? 'Файлы документа успешно удалены'
          : 'Файл документа успешно удален');
        this.update(document);
      } catch (e) {
        handleRequestException(e, this.$toast);
      }
      this.$loader.hide();
    },
    update(document) {
      this.$store.commit('bid/updateDocument', {
        package: document.type,
        name: document.name,
        document
      });
    },
  }
}
</script>

