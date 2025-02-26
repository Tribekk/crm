<template>
  <div
    :class="wrapperClasses"
    class="yo-control yo-button"
  >
    <button
      v-if="!loading"
      :class="resultClass"
      class="btn"
      @click="choose"
    >
      <template v-if="!!label">
        <i class="pi pi-upload mr-3"/>
        <slot>
          {{ label }}
        </slot>
      </template>
      <template v-else>
        <i class="pi pi-upload"/>
      </template>
      <input
        ref="fileInput"
        v-tooltip="tooltip"
        :accept="accept"
        :disabled="isDisabled"
        :multiple="multiple"
        class="hidden"
        type="file"
        v-bind="$attrs"
        @change="change"
      >
    </button>
    <label
      v-else
      :class="resultClass"
      class="btn"
      @click="$emit('click')"
    >
      <loader class="mr-2" height="25" mode="mode_block" width="25"/>
      Загрузка
    </label>
  </div>
</template>

<script>
import {props as propsMixin, slot as slotMixin} from '@app/components/_ui/mixins/common'
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import _ from 'lodash';

export default {
  name: "YoFile",
  components: {Loader},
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
    wrapperClassList: {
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
      let classes = [];
      if (this.loading) classes.push('_loading')
      if (this.disabled) classes.push('_disabled')
      if (!this.wrapperClassList) return classes
      if (_.isArray(this.wrapperClassList)) {
        classes = _.merge(classes, this.wrapperClassList)
      } else if (_.isObject(this.wrapperClassList)) {
        classes = _.merge(classes, Object.keys(this.wrapperClassList).filter(
          key => this.wrapperClassList[key] === true
        ))
      } else {
        classes = _.merge(classes, this.wrapperClassList.split(' '))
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
      this.$emit('change', e);
      // Чтобы была возможность загрузить тот же файл в input
      this.$refs.fileInput.value = '';
    }
  }
}
</script>


<style lang="scss">
@import './styles/common';
</style>
