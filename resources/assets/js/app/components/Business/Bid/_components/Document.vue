<template>
  <div
    :class="cardClass"
    class="box mt-4 p-4"
  >
    <div class="flex justify-space-between flex-col sm:flex-row">
      <div>
        <div class="flex items-center">
          <div class="file mr-5">
            <a class="w-7" :class="documentIconClass"></a>
          </div>
          <div v-if="document.comment" v-tooltip="document.comment" class="comment-info">
            <svg-chat class="text-warning mr-2"/>
          </div>
          <div v-if="shouldBeResigned" v-tooltip="'Необходимо подписать документ'" class="comment-info">
            <svg-info class="text-danger mr-2"/>
          </div>
          <div v-html="documentTitle" class="text-sm sm:text-base"></div>
        </div>
        <div
          v-if="document.description"
          v-html="document.description"
          class="text-sm text-gray-700 mt-2"
        >
        </div>
        <div
          v-if="document.hasTemplate"
          class="description-block"
        >
          <a
            :href="templateUrl"
            target="_blank"
          >
            [Скачать шаблон]
          </a>
        </div>
        <slot name="additional-description"></slot>
      </div>
      <div class="flex mt-4 sm:mt-0">
        <yo-button
          v-if="shouldShowEcp"
          @click="showClientCertificateInfo"
          :class-list="clientEcpButtonClasses"
          label="ЭЦП"
        />
        <yo-button
          v-if="hasBankSignatures"
          @click="showBankCertificateInfo"
          :class-list="bankEcpButtonClasses"
          label="ЭЦП Банка"
        />
<!--        v-if="canUploadDocument"-->
        <yo-file

          @input="input"
          :class-list="uploadButtonClasses"
          :loading="loading"
          :label="uploadButtonLabel"
          :accept="accept"
        />
        <yo-button
          v-if="canGenerateDocument"
          @click="generateDocument"
          :label="generateButtonLabel"
          class-list="btn-outline-primary mr-2"
        />
        <yo-button
          v-if="canDownloadDocument"
          :href="downloadUrl"
          label="Скачать"
          class-list="btn-outline-primary mr-2 nowrap"
        >
          <template #before-icon>
            <svg-download class="lucide w-4 h-4 mr-3"/>
          </template>
        </yo-button>
        <template v-if="isEditable && isDeletable">
          <yo-button
            @click="deleteDocument"
            label="Удалить"
            class-list="btn-outline-primary mr-2"
          />
        </template>
        <slot name="buttons"></slot>
      </div>
    </div>
  </div>
</template>

<script>
import YoFile from "@app/components/_ui/YoFile.vue";
import YoButton from "@app/components/_ui/YoButton.vue";
import _ from 'lodash';
import Ecp from "@app/components/Business/Ecp";
import SvgInfo from "@app/components/svg/SvgInfo.vue";
import SvgChat from "@app/components/svg/SvgChat.vue";
import SvgDownload from "@app/components/svg/SvgDownload.vue";

export default {
  name: "Document",
  components: {SvgDownload, SvgInfo, SvgChat, YoButton, YoFile},
  props: {
    document: {
      required: true,
      type: Object,
    },
    loading: {
      required: false,
      default: false,
    },
    isEditable: {
      required: false,
      default: true,
    },
    hasErrors: {
      required: false,
      default: false,
    },
    downloadUrl: {
      required: false,
    },
    clientSigUrl: {
      required: false,
    },
    bankSigUrl: {
      required: false,
    },
    clientSigValidationUrl: {
      required: false,
    },
    bankSigValidationUrl: {
      required: false,
    },
    templateUrl: {
      required: false,
    },
    showDownloadButton: {
      required: false,
    },
    title: {
      required: false,
      type: String,
    },
    isDeletable: {
      required: false,
      default: false,
    },
    accept: {
      required: false,
      default: '',
    },
    showEcp: {
      required: false,
      default: true,
    },
    documentIconClass: {
      required: false,
      default: 'file file__icon file__icon--directory',
    },
    shouldBeResigned: {
      required: false,
      default: false,
    },
  },
  data() {
    return {
      ecp: new Ecp(),
    }
  },
  computed: {
    documentTitle() {
      if (this.title) {
        return this.title;
      }
      return this.document.title;
    },
    hasClientSignatures() {
      return !_.isEmpty(this.clientSignature);
    },
    hasBankSignatures() {
      return !_.isEmpty(this.bankSignature);
    },
    clientSignature() {
      return this.document.clientSignature || {};
    },
    bankSignature() {
      return this.document.bankSignature || {};
    },
    cardClass() {
      return {
        '__error': this.hasErrors
      }
    },
    clientEcpButtonClasses() {
      const valid = this.clientSignature?.validation_status === 'VALID';
      return {
        'btn-outline-danger': !valid,
        'btn-outline-success': valid,
      }
    },
    bankEcpButtonClasses() {
      const valid = this.bankSignature?.validation_status === 'VALID';
      return {
        'btn-outline-danger': !valid,
        'btn-outline-success': valid,
        'mr-2':true
      }
    },
    canUploadDocument() {
      if (!this.isEditable) {
        return false;
      }
      return this.document.canBeUploaded;
    },
    canGenerateDocument() {
      if (!this.isEditable) {
        return false;
      }
      return this.document.canBeGenerated;
    },
    uploadButtonLabel() {
      if (this.document.uploaded) {
        return 'Обновить файл';
      }
      return 'Загрузить';
    },
    generateButtonLabel() {
      if (this.document.uploaded) {
        return 'Обновить';
      }
      return 'Генерировать';
    },
    canDownloadDocument() {
      if (this.showDownloadButton === undefined) {
        return this.document.uploaded;
      }
      return this.showDownloadButton;
    },
    shouldShowEcp() {
      if (!this.showEcp) {
        return false;
      }
      return this.hasClientSignatures;
    },
    uploadButtonClasses() {
      return {
        'btn-danger': this.hasErrors,
        'btn-outline-primary': !this.hasErrors,
        'mr-2': true,
        'nowrap': true,
      }
    },
  },
  methods: {
    showClientCertificateInfo() {
      const document = {
        date: this.clientSignature.validation_date,
        valid: this.clientSignature.validation_status === 'VALID',
      };
      this.ecp.showCertificateInfo(this.clientSignature.certificate, document, this.clientSigUrl, this.clientSigValidationUrl);
    },
    showBankCertificateInfo() {
      const document = {
        date: this.bankSignature.validation_date,
        valid: this.bankSignature.validation_status === 'VALID',
      };
      this.ecp.showCertificateInfo(this.bankSignature.certificate, document, this.bankSigUrl, this.bankSigValidationUrl);
    },
    input(file) {
      this.$emit('input', [file]);
    },
    generateDocument() {
      this.$emit('generate', this.document);
    },
    deleteDocument() {
      this.$emit('delete', this.document);
    },
  }
}
</script>
<style lang="scss" scoped>
.__error {
  border: 2px solid rgb(var(--color-red-600));
}
</style>
