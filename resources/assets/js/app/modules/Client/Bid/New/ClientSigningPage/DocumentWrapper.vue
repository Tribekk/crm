<template>
  <document
    :document="document"
    :title="documentTitle"
    :is-editable="false"
    :download-url="downloadUrl"
    :template-url="templateUrl"
    :document-icon-class="documentIconClass"
  >
  </document>
</template>

<script>
import Document from "@app/components/Business/Bid/_components/Document.vue";
import ApiDocumentsService from "@/js/api/Bid/DocumentsService";
import qs from 'qs';

export default {
  name: "DocumentWrapper",
  components: {Document},
  props: {
    document: {
      required: true,
      type: Object,
    },
    documentIconClass: {
      required: false,
      default: 'file file__icon file__icon--not-signed',
    },
    isMultiBank: {
      required: true,
      type: Boolean,
    },
  },
  computed: {
    documentBidId() {
      return this.document.bidId;
    },
    documentTitle() {
      if (this.isMultiBank && (this.document.name === 'doc_anketa' || this.document.name === 'doc_credit_history_consent')) {
        return `${this.document.title} по заявке ${this.document.bidNumberRequest}`;
      }
      return this.document.title;
    },
    downloadUrl() {
      const query = qs.stringify({bidId: this.document.bidId, documentName: this.document.name, t: Date.now()});
      return ApiDocumentsService.makeDownloadUrlFromEndpoint(`client/signing/documents/download?${query}`);
    },
    templateUrl() {
      return ApiDocumentsService.makeTemplateDownloadUrl(this.documentBidId, this.document.name);
    },
  },
}
</script>
