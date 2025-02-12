<template>
  <div :class="wrapperClasses" class="yo-control yo-currency-input">
    <slot>
      <label v-if="label" :for="fieldId" v-html="label"></label>
    </slot>
    <currency-input
      :id="fieldId"
      :class="{'_error' : this.hasErrors}"
      :disabled="disabled"
      :placeholder="finalPlaceholder"
      :precision="precision"
      :value="value"
      :valueRange="valueRange"
      autocomplete="off"
      class="form-control"
      type="text"
      @blur="$emit('blur')"
      @change="value => $emit('change', value)"
      @focus="$emit('focus')"
      @input="value => $emit('input', value)"
    />
    <loader v-if="loading" background="true" height="30" width="30"/>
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
    loading: {
      required: false,
      default: false,
    },
    valueRange: {
      type: Object,
      required: false,
      default: null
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
    wrapperClasses() {
      const classes = {};
      if (this.loading) {
        classes['_loading'] = true;
      }
      return classes;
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
