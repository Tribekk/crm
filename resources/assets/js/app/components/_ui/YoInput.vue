<template>
  <div :class="wrapperClasses" class="yo-control yo-input">
    <slot>
      <label v-if="label" :for="fieldId" v-html="label"></label>
    </slot>
    <div
      v-tooltip="tooltip"
      class="input-group"
    >
      <input
        v-bind="$attrs"
        @input="input"
        @focus="() => $emit('focus')"
        @blur="() => $emit('blur')"
        @change="value => $emit('change', value)"
        :id="fieldId"
        :class="{'_error' : this.hasErrors}"
        :name="name"
        :value="value"
        :placeholder="finalPlaceholder"
        :disabled="disabled"
        :type="type"
        class="form-control"
      >
      <loader v-if="loading" background="true" height="30" width="30"/>
    </div>
  </div>
</template>

<script>
import {slot as slotMixin, props as propsMixin} from '@app/components/_ui/mixins/common'
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";

export default {
  name: "YoInput",
  components: {Loader},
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
