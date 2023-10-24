<template>
  <div class="yo-control yo-balance-input">
    <slot>
      <label v-if="label" :for="fieldId" v-html="label"></label>
    </slot>
    <currency-input
      v-model="model"
      @focus="$emit('focus')"
      @blur="$emit('blur')"
      :id="fieldId"
      :disabled="disabled"
      :class="{'_error' : this.hasErrors}"
      :precision="0"
      :placeholder="placeholder"
      type="text"
      autocomplete="off"
      class="form-control"
      @keyup.enter="$emit('keyEnter')"
    />
  </div>
</template>

<script>
import {slot as slotMixin, props as propsMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "YoBalanceInput",
  mixins: [propsMixin, slotMixin],
  props: {
    value: {
      required: true,
    },
    placeholder: {
      required: false,
    }
  },
  computed: {
    model: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
      }
    },
  },
  data() {
    return {
      isNegative: true,
    }
  }
}
</script>
