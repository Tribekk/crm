<template>
  <yo-input
    v-bind="$attrs"
    v-mask="mask"
    v-on="$listeners"
    :value="value"
    :disabled="disabled"
    :placeholder="placeholder"
  />
</template>

<script>
import YoInput from "@app/components/_ui/YoInput.vue";
import {mask} from 'vue-the-mask';
import RulesMixin from '@app/components/_ui/Specific/mixins/rules';

export default {
  name: "YoInn",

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
      return ['############'];
    },
    rules() {
      return {regex: /(^\d{10}$)|(^\d{12}$)/};
    },
  },
}
</script>
