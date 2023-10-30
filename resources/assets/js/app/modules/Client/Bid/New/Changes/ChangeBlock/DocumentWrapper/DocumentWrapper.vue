<template>
  <document
    @input="documentChange"
    :bid-id="bidId"
    :document="document"
    :loading="loading"
    :is-editable="isEditable"
    :has-errors="hasErrors"
    :download-url="downloadUrl"
    :client-sig-url="clientSigUrl"
    :bank-sig-url="bankSigUrl"
  />
</template>

<script>
import Document from "@app/components/Business/Bid/_components/Document.vue";
import ApiChangesService from "@/js/api/Bid/ChangesService";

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
      type: Number,
    },
    changeNumber: {
      required: true,
      type: Number,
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
  },
  computed: {
    downloadUrl() {
      return ApiChangesService.makeDownloadUrl(this.bidId, this.changeNumber, this.document.name);
    },
    clientSigUrl() {
      return ApiChangesService.makeSignedDownloadUrl(this.bidId, this.changeNumber, this.document.name, 'client');
    },
    bankSigUrl() {
      return ApiChangesService.makeSignedDownloadUrl(this.bidId, this.changeNumber, this.document.name, 'bank');
    }
  },
  methods: {
    documentChange(files) {
      this.$emit('input', files[0]);
    }
  }
}
</script>
