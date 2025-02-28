<template>
  <div class="yo-control yo-select">
    <slot>
      <label v-if="label" :for="fieldId" v-html="label"></label>
    </slot>
    <select
      v-if="containsObjects"
      :id="fieldId"
      v-model="model"
      v-tooltip="tooltip"
      :class="[selectClass, this.hasErrors ? '_error' : '', 'form-control']"
      :disabled="disabled"
      class="form-select"
      @blur="$emit('blur')"
      @change="change"
      @focus="$emit('focus')"
    >
      <option v-if="!containsNullValue" :value="null" disabled>{{ placeholder }}</option>
      <option v-for="item in list"
              :key="item[valueKey]"
              :disabled="item.disabled"
              :selected="item[valueKey] === model"
              :value="item[valueKey]"
      >
        {{ item[optionKey] }}
      </option>
    </select>
    <select
      v-else
      :id="fieldId"
      v-model="model"
      v-tooltip="tooltip"
      :class="[selectClass, this.hasErrors ? '_error' : '', 'form-control']"
      :disabled="disabled"
      @change="change"
    >
      <option v-if="!containsNullValue" :value="null" disabled>{{ placeholder }}</option>
      <option v-for="item in list"
              :key="item"
              :disabled="disabled"
              :selected="item === model"
              :value="item"
      >
        {{ item }}
      </option>
    </select>
  </div>
</template>

<script>

import {props as propsMixin, slot as slotMixin} from '@app/components/_ui/mixins/common'
import _ from 'lodash';

export default {
  name: "YoSelect",
  mixins: [slotMixin, propsMixin],
  props: {
    value: {
      required: true,
    },
    list: {
      required: true,
      type: Array,
    },
    optionKey: {
      required: false,
      default: 'label',
    },
    valueKey: {
      required: false,
      default: 'value',
    },
    placeholder: {
      required: false,
      default: 'Выберите значение',
    },
    selectClass: {
      required: false,
      default: '',
    },
    disabled: {
      required: false,
      default: false,
    },
  },
  computed: {
    containsNullValue() {
      if (this.containsObjects) {
        return Object.values(this.list).some(item => item[this.valueKey] === null);
      }
      return this.list.some(item => item === null);
    },
    containsObjects() {
      if (this.list.length === 0) {
        return false;
      }
      return _.isObject(this.list[0]);
    },
    model: {
      get() {
        if (_.isNil(this.value)) {
          return null;
        }
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
      },
    }
  },
  methods: {
    change(value) {
      this.$emit('change', value);
    }
  }
}
</script>
<style lang="scss" scoped>
.yo-select select {
  color: black;
}
</style>
