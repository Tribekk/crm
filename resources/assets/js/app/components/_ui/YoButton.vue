<template>
  <component
    v-tooltip="tooltip"
    v-bind="attributes"
    :is="tag"
    v-on="$listeners"
    class="yo-control yo-button btn "
  >
    <slot name="before-icon"></slot>
    <loader v-if="loading" :background="true" height="30" width="30"/>
    <slot>{{ label }}</slot>
  </component>
</template>

<script>
import { slot as slotMixin, props as propsMixin } from '@app/components/_ui/mixins/common'
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import _ from 'lodash';

export default {
  name: "YoButton",
  components: {Loader},
  mixins: [propsMixin, slotMixin],
  props: {
    loading: {
      required: false,
      default: false,
    },
    type: {
      required: false,
    },
    classList: {
      required: false,
      type: [String, Array, Object],
    },
    // Если указана ссылка, то кнопка будет отрендерена в виде ссылки
    href: {
      required: false,
      type: String,
    }
  },
  computed: {
    isDisabled() {
      return this.disabled || this.loading;
    },
    tag() {
      if (this.href) {
        return 'a';
      }
      return 'button';
    },
    resultClass() {
      let list = [];
      if (this.type) {
        list.push(`_${ this.type }`);
      }
      if (this.classList) {
        if (_.isArray(this.classList)) {
          list = _.merge(list, this.classList)
        } else if (_.isObject(this.classList)) {
          const filter = key => this.classList[key] === true;
          const filtered = Object.keys(this.classList).filter(filter)
          list = _.merge(list, filtered)
        } else {
          list = _.merge(list, this.classList.split(' '))
        }
      }
      if (this.loading) {
        list.push('_loading');
      }
      return list;
    },
    attributes() {
      const result = {
        disabled: this.isDisabled,
        'class': this.resultClass,
      };
      if (this.href) {
        result.href = this.href;
        if (!this.$store.getters.mobileMode) {
          result.target = '_blank';
        }
      }
      return result;
    }
  },
  methods: {
  }
}
</script>

<style lang="scss">
@import './styles/common';
</style>
