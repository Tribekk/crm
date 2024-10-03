<template>
  <div class="yo-control yo-select">
    <slot>
      <label v-if="label" :for="fieldId" v-html="label"></label>
    </slot>
    <select
      v-if="containsObjects"
      v-model="model"
      v-tooltip="tooltip"
      @change="change"
      @focus="$emit('focus')"
      @blur="$emit('blur')"
      :id="fieldId"
      :class="[selectClass, this.hasErrors ? '_error' : '', 'form-control']"
      class="form-select"
      :disabled="disabled"
    >
      <option v-if="!containsNullValue" :value="null" disabled>{{ placeholder }}</option>
      <option v-for="item in list"
              :value="item[valueKey]"
              :key="item[valueKey]"
              :selected="item[valueKey] === model"
              :disabled="item.disabled"
      >
        {{ item[optionKey] }}
      </option>
    </select>
    <select
      v-else
      v-model="model"
      v-tooltip="tooltip"
      @change="change"
      :id="fieldId"
      :class="[selectClass, this.hasErrors ? '_error' : '', 'form-control']"
    >
      <option v-if="!containsNullValue" :value="null" disabled>{{ placeholder }}</option>
      <option v-for="item in list"
              :value="item"
              :key="item"
              :selected="item === model"
              :disabled="disabled"
      >
        {{ item }}
      </option>
    </select>
  </div>
</template>

<script>

import {slot as slotMixin, props as propsMixin} from '@app/components/_ui/mixins/common'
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
    }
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
<style scoped lang="scss">
.yo-select select {
  color: black;
}
</style>
