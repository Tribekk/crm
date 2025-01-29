<template>
  <div class="yo-control yo-balance-input">
    <slot>
      <label v-if="label" :for="fieldId" v-html="label"></label>
    </slot>
    <currency-input
      :id="fieldId"
      v-model="model"
      :class="{'_error' : this.hasErrors}"
      :disabled="disabled"
      :placeholder="placeholder"
      :precision="0"
      autocomplete="off"
      class="form-control"
      type="text"
      @blur="$emit('blur')"
      @focus="$emit('focus')"
      @keyup.enter="$emit('keyEnter')"
    />
  </div>
</template>

<script>
import {props as propsMixin, slot as slotMixin} from '@app/components/_ui/mixins/common'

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
