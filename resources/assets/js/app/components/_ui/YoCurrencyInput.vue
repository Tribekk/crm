<template>
  <div :class="wrapperClass" class="yo-control yo-currency-input">
    <slot>
      <label v-if="label" :for="fieldId" v-html="label"></label>
    </slot>
    <currency-input
      :id="fieldId"
      :class="inputClass"
      :disabled="disabled"
      :placeholder="finalPlaceholder"
      :precision="precision"
      :step="step"
      :value="value"
      :valueRange="valueRange"
      autocomplete="off"
      class="form-control"
      type="text"
      @blur="$emit('blur')"
      @change="v => $emit('change', v)"
      @focus="$emit('focus')"
      @input="v => $emit('input', v)"
    />
    <loader v-if="loading" :background="true" height="30" width="30"/>
  </div>
</template>

<script>
import {props as propsMixin, slot as slotMixin} from '@app/components/_ui/mixins/common'
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";

export default {
  name: "YoCurrencyInput",
  components: {Loader},
  mixins: [propsMixin, slotMixin],
  props: {
    value: {
      required: false,
    },
    placeholder: {
      required: false,
    },
    precision: {
      required: false,
      default: 2,
    },
    step: {
      required: false,
      default: 1,
    },
    loading: {
      required: false,
      default: false,
    },
    valueRange: {
      type: Object,
      required: false,
      default: null
    },
    customClass: {
      type: [Object, String],
      required: false,
      default: () => {}
    },
  },
  computed: {
    finalPlaceholder() {
      if (this.placeholder) {
        return this.placeholder;
      }
      const text = (this.label || 'значение').toLocaleLowerCase();
      return `Введите ${text}`
    },
    wrapperClass() {
      return { '_loading': this.loading}
    },
    inputClass() {
      if (typeof this.customClass === 'string') {
        return this.customClass + (this.hasErrors ? ' _error' : '');
      }
      return { ...this.customClass, '_error' : this.hasErrors }
    },
  },
  data() {
    return {
      isNegative: true,
    }
  },
}
</script>
<style lang="scss" scoped>
.yo-currency-input {
  &._loading {
    position: relative;
  }
}
</style>
