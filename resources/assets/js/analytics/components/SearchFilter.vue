<template>
  <div>
    <input
      v-model="search"
      type="text"
      @input="input"
      :placeholder="placeholder"
      class="form-control"
    />
  </div>
</template>

<script>

export default {
  name: "SearchFilter",
  props: {
    placeholder: {
      type: [String],
      default: null
    }
  },
  data() {
    return {
      search: null,
    };
  },
  async created() {
    this.loadFilter()
  },
  methods: {
    input() {
      localStorage.setItem('analytics.filter.search', this.search);
      this.emit()
    },
    loadFilter() {
      this.search = localStorage.getItem('analytics.filter.search') ?? null
      this.emit()
    },
    emit() {
      this.$emit('change', {
        search: this.search
      })
    },
  },
}
</script>
