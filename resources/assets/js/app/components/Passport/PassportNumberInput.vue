<template>
  <yo-input
    v-mask="mask"
    :disabled="disabled"
    :placeholder="placeholder"
    :value="value"
    v-bind="$attrs"
    v-on="$listeners"
  />
</template>

<script>
import YoInput from "@app/components/_ui/YoInput.vue";
import RulesMixin from '@app/components/mixins/rules';
import {mask} from 'vue-the-mask';

export default {
  name: "PassportNumberInput",

  directives: {mask},

  mixins: [RulesMixin],

  components: {YoInput},

  props: {
    value: {
      required: true,
    },
    placeholder: {
      type: String,
      default: null,
    },
    disabled: {
      type: Boolean,
      default: false,
    }
  },

  computed: {
    mask() {
      return ['######'];
    },
    rules() {
      return {regex: /(^\d{6}$)/};
    },
  },
}
</script>
