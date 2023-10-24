<template>
  <div class="yo-control yo-radio">
    <input
      v-model="model"
      :id="fieldId"
      :class="{'_error' : this.hasErrors}"
      :disabled="disabled"
      :value="val"
      type="radio"
    >
    <label
      v-if="hasDefaultSlot"
      :for="fieldId"
    >
      <slot></slot>
    </label>
    <label
      v-else-if="label"
      :for="fieldId"
      v-html="label">
    </label>
  </div>
</template>

<script>
import {slot as slotMixin, props as propsMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "YoRadio",
  mixins: [slotMixin, propsMixin],
  props: {
    value: {
      required: true,
    },
    val: {
      required: false,
    }
  },
  computed: {
    model: {
      get() {
        return this.value
      },
      set(value) {
        this.$emit('input', value);
        this.$emit('change', value);
      }
    }
  },
}
</script>
