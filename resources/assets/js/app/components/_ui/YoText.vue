<template>
  <div :class="wrapperClasses" class="yo-control yo-text">
    <slot>
      <label v-if="label" :for="fieldId" class="form-label" v-html="label"></label>
    </slot>
    <div class="input-group">
      <textarea
        :id="fieldId"
        v-tooltip="tooltip"
        :class="{'_error' : this.hasErrors}"
        :disabled="disabled"
        :name="name"
        :placeholder="finalPlaceholder"
        :value="value"
        :rows="rows"
        class="form-control resize-none"
        v-bind="$attrs"
        @blur="() => $emit('blur')"
        @focus="() => $emit('focus')"
        @input="input"
      />
    </div>
  </div>
</template>

<script>
import {props as propsMixin, slot as slotMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "YoText",
  mixins: [propsMixin, slotMixin],
  props: {
    value: {
      required: true,
    },
    placeholder: {
      required: false,
    },
    loading: {
      required: false,
      default: false,
    },
    type: {
      required: false,
      default: 'text',
    },
    rows: {
      required: false,
      default: 3,
    },
  },
  computed: {
    wrapperClasses() {
      const classes = {};
      if (this.loading) {
        classes['_loading'] = true;
      }
      return classes;
    },
    finalPlaceholder() {
      if (this.placeholder) {
        return this.placeholder;
      }
      const text = (this.label || 'значение').toLocaleLowerCase();
      return `Введите ${text}`
    }
  },
  methods: {
    input(e) {
      this.$emit('input', e.target.value);
    }
  }
}
</script>

<style lang="scss" scoped>
.yo-input {
  &._loading {
    position: relative;
  }
}
</style>
