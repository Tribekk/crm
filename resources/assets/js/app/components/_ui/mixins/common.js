const slot = {
  computed: {
    hasDefaultSlot() {
      return !!this.$slots.default;
    },
  }
}

const props = {
  props: {
    id: {
      required: false,
    },
    disabled: {
      required: false,
      default: false,
    },
    label: {
      required: false,
      type: String,
    },
    name: {
      required: false,
    },
    hasErrors: {
      required: false,
      default: false,
    },
    tooltip: {
      required: false,
      default: null,
    }
  },
  computed: {
    fieldId() {
      return this.id || `yo-field-${this._uid}`;
    }
  }
}

export {slot, props}
