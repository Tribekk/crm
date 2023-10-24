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
import RulesMixin from '@app/components/_ui/Specific/mixins/rules';

export default {
  name: "YoHasLicensesSelect",
  components: {YoSelect},
  mixins: [RulesMixin],
  props: {
    value: {
      required: true,
    },
  },
  data() {
    return {
      list: [{label: 'Не требуется', value: null},{label: 'Да', value: true}, {label: 'Нет', value: false}]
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
