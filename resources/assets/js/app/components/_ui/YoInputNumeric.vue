<template>
  <div class="yo-control yo-input">
    <slot>
      <label v-if="label" :for="fieldId" v-html="label"></label>
    </slot>
    <currency-input
      @input="value => $emit('input', value)"
      @change="value => $emit('change', value)"
      :id="fieldId"
      :disabled="disabled"
      :class="{'_error' : this.hasErrors}"
      :precision="precision"
      :placeholder="finalPlaceholder"
      :value="value"
      type="text"
      class="form-control"
      autocomplete="off"
    />
  </div>
</template>

<script>
import {slot as slotMixin, props as propsMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "YoInputNumeric",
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
      default: 0,
    },
  },
  computed: {
    finalPlaceholder() {
      if (this.placeholder) {
        return this.placeholder;
      }
      const text = (this.label || 'значение').toLocaleLowerCase();
      return `Введите ${text}`
    }
  },
  data() {
    return {
      isNegative: true,
    }
  },
}
</script>

<style scoped>

</style>
