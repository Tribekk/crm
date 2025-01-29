<template>
  <div>
    <ul class="pagination mt-4">
      <li @click="$emit('input', previous)">
        <div :class="{'disabled':!previous, 'cursor-pointer':!!previous}" class="page-link prev">
          <span class="_next-icon ">
            <svg fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                 stroke-width="2" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><polyline
              points="15 18 9 12 15 6"></polyline></svg>
          </span>
          <div class="_next-title ">Назад</div>
        </div>
      </li>
      <li @click="$emit('input', next)">
        <div :class="{'disabled':!next, 'cursor-pointer':!!next}" class="page-link next">
          <span class="_next-icon ">
            <svg fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                 stroke-width="2" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><polyline
              points="9 18 15 12 9 6"></polyline></svg>
          </span>
          <div class="_prev-title ">Вперед</div>
        </div>
      </li>
    </ul>
  </div>
</template>

<script>

export default {
  name: "YoCursorPagination",
  props: {
    next: {
      type: [String, null],
      default: null,
    },
    previous: {
      type: [String, null],
      default: null,
    },
  },
  computed: {
    buttonFormat() {
      return this.arrowFormat ? '_arrow_format' : '';
    },
    prevText() {

      return '<span class="_next-icon ' + this.buttonFormat + '"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg></span><div class="_next-title ' + this.buttonFormat + '">Назад</div>'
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
