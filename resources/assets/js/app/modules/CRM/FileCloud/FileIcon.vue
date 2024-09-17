<template>
  <span>
    <i v-if="isExcel" class="pi pi-file-excel text-8xl text-gray-400 mb-2"/>
    <i v-else-if="isWord" class="pi pi-file-word text-8xl text-gray-400 mb-2"/>
    <i v-else-if="isPdf" class="pi pi-file-pdf text-8xl text-gray-400 mb-2"/>
    <i v-else class="pi pi-file text-8xl text-gray-400 mb-2"/>
  </span>
</template>
<script>

export default {
  name: "FileIcon",
  props: {
    extension: {
      type: String,
      required: false,
    }
  },
  computed: {
    isExcel() {
      return this.extension === 'xlsx'
        || this.extension === 'xlsm'
        || this.extension === 'xlsb'
        || this.extension === 'xltx'
        || this.extension === 'xltm'
        || this.extension === 'xls'
        || this.extension === 'xlt'
        || this.extension === 'xls'
        || this.extension === 'csv'
        || this.extension === 'xml'
        || this.extension === 'xlam'
        || this.extension === 'xla'
        || this.extension === 'xlw';
    },
    isWord() {
      return this.extension === 'doc'
        || this.extension === 'docm'
        || this.extension === 'docx'
        || this.extension === 'dot'
        || this.extension === 'dotx'
        || this.extension === 'odt'
        || this.extension === 'rtf'
        || this.extension === 'wps';
    },
    isPdf() {
      return this.extension === 'pdf';
    },
  },
}
</script>
