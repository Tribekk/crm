<template>
  <yo-select
    v-bind="$attrs"
    @input="input"
    @focus="$emit('focus')"
    @blur="$emit('blur')"
    :value="value"
    :list="list"
  />
</template>

<script>

import YoSelect from "@app/components/_ui/YoSelect.vue";
import _ from 'lodash';
import {MaritalStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "YoMaritalStatusSelect",
  components: {YoSelect},
  props: {
    value: {
      required: true,
    },
  },
  data() {
    return {
      list: _.map(MaritalStatusEnum.list(), item => ({label: item.title, value: item.id}))
    }
  },
  methods: {
    input(value) {
      this.$emit('input', value);
      this.$emit('change', value);
    }
  }
}
</script>
