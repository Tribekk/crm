<template>
  <div
    :class="wrapperClasses"
    class="yo-control yo-button"
  >
    <button
      v-if="!loading"
      @click="choose"
      :class="resultClass"
      class="btn"
    >
      <svg-upload class="lucide w-4 h-4 mr-3"/>
      <slot>
        {{ label }}
      </slot>
      <input
        v-bind="$attrs"
        v-tooltip="tooltip"
        @change="change"
        :disabled="isDisabled"
        :multiple="multiple"
        :accept="accept"
        ref="fileInput"
        type="file"
        class="hidden"
      >
    </button>
    <label
      v-else
      @click="$emit('click')"
      :class="resultClass"
      class="btn"
    >
      <loader mode="mode_block" height="25" width="25" class="mr-2"/>
      Загрузка
    </label>
  </div>
</template>

<script>
import {slot as slotMixin, props as propsMixin} from '@app/components/_ui/mixins/common'
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import _ from 'lodash';
import SvgUpload from "@app/components/svg/SvgUpload.vue";

export default {
  name: "YoFile",
  components: {SvgUpload, Loader},
  mixins: [propsMixin, slotMixin],
  props: {
    value: {
      required: false,
    },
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
    disabled: {
      required: false,
      default: false,
    },
    multiple: {
      required: false,
      default: false,
    },
    accept: {
      required: false,
      default: '',
    },
  },
  data() {
    return {
      file: null,
    }
  },
  computed: {
    model: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
      },
    },
    resultClass() {
      let list = [];
      if (this.type) {
        list.push(`_${this.type}`);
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
      if (this.hasErrors) {
        list.push('btn-danger');
      }
      return list;
    },
    wrapperClasses() {
      const classes = {};
      if (this.loading) {
        classes['_loading'] = true;
      }
      if (this.disabled) {
        classes['_disabled'] = true;
      }
      return classes;
    },
    isDisabled() {
      return this.disabled || this.loading;
    },
  },

  methods: {
    choose() {
      this.$emit('click');
      this.$refs.fileInput.click();
    },
    change(e) {
      if (!this.multiple) {
        this.model = e.target.files[0];
      } else {
        this.model = e.target.files;
      }
      // Чтобы была возможность загрузить тот же файл в input
      this.$refs.fileInput.value = '';
      this.$emit('change', e);
    }
  }
}
</script>


<style lang="scss">
@import './styles/common';
</style>
