<template>
  <document
    v-if="showDocument"
    @input="input"
    @generate="generate"
    @delete="deleteDocument"
    :document="document"
    :title="documentTitle"
    :loading="loading"
    :is-editable="isEditable"
    :has-errors="hasErrors"
    :download-url="downloadUrl"
    :client-sig-url="clientSigUrl"
    :bank-sig-url="bankSigUrl"
    :template-url="templateUrl"
    :show-download-button="showDownloadButton"
    :is-deletable="isDeletable"
    :accept="accept"
    :show-ecp="shouldShowEcp"
    :client-sig-validation-url="clientSigValidationUrl"
    :bank-sig-validation-url="bankSigValidationUrl"
    :should-be-resigned="shouldBeResigned"
  >
    <template v-slot:buttons>
      <slot name="buttons"></slot>
    </template>
    <template v-slot:additional-description>
      <slot name="additional-description"></slot>
    </template>
  </document>
</template>

<script>
import Document from "@app/components/Business/Bid/_components/Document.vue";
import ApiDocumentsService from "@/js/api/Bid/DocumentsService";
import ApiEcpService from "@/js/api/Bid/EcpService";
import {mapGetters} from "vuex";
import {BidStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "DocumentWrapper",
  components: {Document},
  props: {
    document: {
      required: true,
      type: Object,
    },
    bidId: {
      required: true,
      type: String,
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
    isDeletable: {
      required: false,
      default: false,
    },
    accept: {
      required: false,
      default: '',
    },
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isMultiBankMasterBid: 'bid/isMultiBankMasterBid',
    }),
    documentBidId() {
      return this.document.bidId || this.bidId;
    },
    documentTitle() {
      if (this.shouldRenderBidLink) {
        return this.documentTitleWithLink;
      }
      return this.plainDocumentTitle;
    },
    plainDocumentTitle() {
      if (this.shouldRenderBidNumber) {
        return `${this.document.title} по заявке ${this.document.bidNumberRequest}`;
      }
      return this.document.title;
    },
    documentTitleWithLink() {
      if (this.shouldRenderBidNumber) {
        return `${this.document.title} по заявке
                <a href="/bids/new/${this.documentBidId}/documents" target="_blank">${this.document.bidNumberRequest}</a>`;
      }
      return this.document.title;
    },
    shouldRenderBidNumber() {
      if (!this.isMultiBankMasterBid) {
        return false;
      }
      return this.document.name === 'doc_anketa' || this.document.name === 'doc_credit_history_consent';
    },
    shouldRenderBidLink() {
      if (!this.isMultiBankMasterBid) {
        return false;
      }

      const attachedBid = this.bid.attachedBankSlugs
        .find(bid => bid.id === this.document.bidId);

      if (!attachedBid) {
        return false;
      }

      return attachedBid.isDetachedFromMultiBank
        || !BidStatusEnum.from(attachedBid.status).in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)
    },
    showDocument() {
      return this.document.showToAgent;
    },
    downloadUrl() {
      return ApiDocumentsService.makeDownloadUrl(this.documentBidId, this.document.name);
    },
    templateUrl() {
      return ApiDocumentsService.makeTemplateDownloadUrl(this.documentBidId, this.document.name);
    },
    clientSigUrl() {
      if (!this.document.clientSignature?.id) {
        return '#';
      }
      return ApiEcpService.makeDownloadSignatureUrl(this.documentBidId, this.document.clientSignature.id);
    },
    bankSigUrl() {
      if (!this.document.bankSignature?.id) {
        return '#';
      }
      return ApiEcpService.makeDownloadSignatureUrl(this.documentBidId, this.document.bankSignature.id);
    },
    clientSigValidationUrl() {
      if (!this.document.clientSignature?.id) {
        return '#';
      }
      return ApiEcpService.makeValidateSignatureUrl(this.documentBidId, this.document.clientSignature.id);
    },
    bankSigValidationUrl() {
      if (!this.document.bankSignature?.id) {
        return '#';
      }
      return ApiEcpService.makeValidateSignatureUrl(this.documentBidId, this.document.bankSignature.id);
    },
    showDownloadButton() {
      return this.document.uploaded;
    },
    shouldShowEcp() {
      const status = BidStatusEnum.from(this.bid.status);
      return !status.in(
        BidStatusEnum.STATUS_DRAFT,
        BidStatusEnum.STATUS_RETURNED_TO_REWORK,
      );
    },
    shouldBeResigned() {
      if (this.bid.status === BidStatusEnum.STATUS_DRAFT.id) {
        return false;
      }
      return this.document.uploaded === true
        && this.document.needToSign
        && !this.document.signed;
    },
  },
  methods: {
    input(files) {
      this.$emit('input', files);
    },
    generate(document) {
      this.$emit('generate', document);
    },
    deleteDocument(document) {
      this.$emit('delete', document);
    },
  }
}
</script>
