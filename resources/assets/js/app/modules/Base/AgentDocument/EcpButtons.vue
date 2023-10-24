<template>
  <div class=" nowrap" v-tooltip="getTooltip">
    <button
      @click="sign(documents)"
      class="btn  btn-primary _sm _sm-12"
      :disabled="!allDocumentsUploaded"
    >
      Подписать и направить в банк
    </button>
  </div>
</template>

<script>
export default {
  name: "EcpButtons",
  props: {
    documents: {
      type: Array,
      required: true,
    },
  },
  computed: {
    allDocumentsUploaded() {
      return this.documents.length !== 0
        && this.documents.filter(item => item.uploaded === false).length === 0;
    },
    getTooltip() {
      return {
        content: this.allDocumentsUploaded ? 'Подписать документы' : 'Необходимо загрузить все документы'
      };
    },
  },
  methods: {
    sign() {
      this.$emit('sign');
    },
  }
}
</script>
<style scoped lang="scss">
.btn:nth-child(n + 2) {
  margin-left: 5px;
}
</style>
