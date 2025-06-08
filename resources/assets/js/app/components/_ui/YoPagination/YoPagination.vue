<template>
  <paginate
    v-model="page"
    :containerClass="'pagination mt-4'"
    :nextLinkClass="'page-link next'"
    :nextText="nextText"
    :pageClass="'page-item'"
    :pageCount="pageCount"
    :pageLinkClass="'page-link'"
    :prevLinkClass="'page-link prev'"
    :prevText="prevText"
    @input="updatePage"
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
::v-deep(.pagination) {
  display: flex;
  justify-content: center;
  gap: 0.5rem;
  flex-wrap: wrap;
  margin-top: 1rem;
}

::v-deep(.page-item) {
  list-style: none;
}

::v-deep(.page-link) {
  display: flex;
  align-items: center;
  justify-content: center;
  min-width: 2.25rem;
  height: 2.25rem;
  padding: 0.25rem 0.5rem;
  font-size: 0.875rem;
  background-color: #fff;
  border: 1px solid #e0e0e0;
  border-radius: 0.375rem;
  color: #333;
  cursor: pointer;
  transition: all 0.2s ease;
}

::v-deep(.page-link:hover) {
  background-color: #f2f2f2;
  color: #000;
}

::v-deep(.page-item.active .page-link) {
  background-color: #e0f0ff;
  border-color: #3399ff;
  color: #0066cc;
  font-weight: 600;
}

::v-deep(._next-icon svg) {
  vertical-align: middle;
}

::v-deep(._next-title),
::v-deep(._prev-title) {
  margin-left: 0.25rem;
  font-size: 0.875rem;
}
</style>

