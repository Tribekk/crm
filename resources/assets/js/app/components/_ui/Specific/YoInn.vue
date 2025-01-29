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
