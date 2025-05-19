<template>
  <div class="yo-control yo-checkbox">
    <label :for="fieldId" class="flex items-center">
      <input
        type="checkbox"
        :id="fieldId"
        :checked="model"
        :disabled="disabled"
        @change="toggle"
        class="form-checkbox mr-2"
      />
      <span v-html="label"></span>
    </label>
  </div>
</template>

<script>
import { props as propsMixin, slot as slotMixin } from "@app/components/_ui/mixins/common";

export default {
  name: "YoCheckbox",
  mixins: [slotMixin, propsMixin],
  props: {
    value: {
      type: Boolean,
      default: false,
    },
    label: {
      type: String,
      default: '',
    },
    disabled: {
      type: Boolean,
      default: false,
    },
  },
  computed: {
    model: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit("input", value);
      },
    },
  },
  methods: {
    toggle(event) {
      this.model = event.target.checked;
    },
  },
};
</script>

<style scoped lang="scss">
.yo-checkbox input[type="checkbox"] {
  cursor: pointer;
}
</style>
