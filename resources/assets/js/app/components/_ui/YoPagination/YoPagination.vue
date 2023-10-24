<template>
  <paginate
    v-model="page"
    @input="updatePage"
    :pageCount="pageCount"
    :containerClass="'pagination mt-4'"
    :pageClass="'page-item'"
    :pageLinkClass="'page-link'"
    :prevLinkClass="'page-link prev'"
    :nextLinkClass="'page-link next'"
    :prevText="prevText"
    :nextText="nextText"
  />

</template>

<script>
import Paginate from 'vuejs-paginate';

export default {
  name: "YoPagination",
  components: {Paginate},
  data() {
    return {
      page: 1
    }
  },
  props: {
    value: {
      require: true,
    },
    pageCount: {
      require: true,
    },
    arrowFormat: {
      require: false,
      default: false
    }
  },
  created() {
    this.page = this.value;
  },
  computed: {
    buttonFormat() {
      return this.arrowFormat ? '_arrow_format' : '';
    },
    prevText() {

      return '<span class="_next-icon ' + this.buttonFormat + '">' +
        '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>' +
        '</span><div class="_next-title ' + this.buttonFormat + '">Назад</div>'
    },
    nextText() {
      return '<span class="_next-icon ' + this.buttonFormat + '">' +
        '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>' +
        '</span><div class="_prev-title ' + this.buttonFormat + '">Вперед</div>'
    },
  },
  methods: {
    updatePage(value) {
      this.$emit('input', value)
    }
  },
  watch: {
    value() {
      this.page = this.value;
    }
  }
}
</script>

<style scoped>

</style>
