export default {
  computed: {
    rules() {
      return {};
    },
  },
  watch: {
    rules: {
      immediate: true,
      handler(rules) {
        if (this.$parent.$options.name === 'ValidationProvider') {
          return this.$parent.$emit('rules-changed', rules);
        }
        this.$emit('rules-changed', rules);
      }
    }
  }
}
