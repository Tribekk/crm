export default {
  name: "FilterBlock",

  directives: {
    debounce: {
      timeout: null,
      initialized: false,

      update: (el, binding) => {
        // Чтобы не было ложных обновлений при первой записи значения
        if (!binding.def.initialized) {
          binding.def.initialized = true;
          return;
        }
        if (binding.def.timeout !== null) {
          clearTimeout(binding.def.timeout);
        }
        binding.def.timeout = setTimeout(() => {
          el.dispatchEvent(new Event('change'));
          clearTimeout(binding.def.timeout);
          binding.def.timeout = null;
        }, 500)
      },
    },
  },

  props: {
    filter: {
      required: true,
      type: Object
    },
  },

  computed: {
    currentYear() {
      return new Date().getFullYear();
    },
    currentMonth() {
      return new Date().getMonth() + 1;
    },
    issetFilter() {
      return this.filter.agentName ||
        this.filter.paid ||
        this.filter.signed ||
        this.filter.month !== this.currentMonth ||
        this.filter.year !== this.currentYear
        ;
    },
  },

  methods: {
    resetFilter() {
      this.filter.agentName = null;
      this.filter.paid = false;
      this.filter.signed = false;
      this.filter.month = this.currentMonth;
      this.filter.year = this.currentYear;
    },
  },

  watch: {
    filter: {
      deep: true,
      handler() {
        this.$emit('changed');
      }
    }
  }
}
