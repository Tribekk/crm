<template>
  <div :class="wrapperClasses" class="yo-control yo-text">
    <slot>
      <label v-if="label" :for="fieldId" class="form-label" v-html="label"></label>
    </slot>
    <div class="input-group">
      <textarea
        v-bind="$attrs"
        v-tooltip="tooltip"
        @input="input"
        @focus="() => $emit('focus')"
        @blur="() => $emit('blur')"
        :id="fieldId"
        :class="{'_error' : this.hasErrors}"
        :name="name"
        :value="value"
        class="form-control"
        :placeholder="finalPlaceholder"
        :disabled="disabled"
      />
    </div>
  </div>
</template>

<script>
import {slot as slotMixin, props as propsMixin} from '@app/components/_ui/mixins/common'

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
    }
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
