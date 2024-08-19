<template>
  <div class="yo-control yo-select">
    <slot>
      <label v-if="label" :for="fieldId" v-html="label"></label>
    </slot>
    <select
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
      <optgroup
        v-for="group in groupedList"
        :label="buildGroupTitle(group)"
      >
        <option
          v-for="item in group"
          :value="item[valueKey]"
          :key="item[valueKey]"
          :selected="item[valueKey] === model"
        >
          {{ item[optionKey] }}
        </option>
      </optgroup>
    </select>

  </div>
</template>

<script>

import {slot as slotMixin, props as propsMixin} from '@app/components/_ui/mixins/common'
import _ from 'lodash';

export default {
  name: "YoGroupedSelect",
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
    groupByPath: {
      required: true,
      type: String,
    },
    groupByTitlePath: {
      required: true,
      type: String,
    },
    nullGroupTitle: {
      required: false,
      type: String,
      default: 'Без группы',
    }
  },
  computed: {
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
    },
    groupedList() {
      return _.groupBy(this.list, this.groupByPath)
    },
  },
  methods: {
    change(value) {
      this.$emit('change', value);
    },
    buildGroupTitle(group) {
      return _.get(group[0], this.groupByTitlePath) || this.nullGroupTitle
    },
  }
}
</script>
<style scoped lang="scss">
.yo-select select {
  color: black;
}
</style>
