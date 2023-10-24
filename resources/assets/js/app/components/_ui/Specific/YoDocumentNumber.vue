<template>
  <yo-input
    v-bind="$attrs"
    v-mask="mask"
    v-on="$listeners"
    :value="value"
  />
</template>

<script>
import YoInput from "@app/components/_ui/YoInput.vue";
import {mask} from 'vue-the-mask'
import RulesMixin from '@app/components/_ui/Specific/mixins/rules';

export default {
  name: "YoDocumentNumber",
  directives: {mask},
  mixins: [RulesMixin],
  components: {YoInput},
  props: {
    value: {
      required: true,
    },
    documentType: {
      required: false,
      type: String,
    },
  },
  computed: {
    mask() {
      if (this.documentType === 'PASSPORT') {
        return {mask: 'FFFFFF', tokens: this.maskTokens};
      }
      // Маска на 64 символа позволяющая вводить буквы и цифры
      return {mask: [...Array(64)].map(() => 'F').join(''), tokens: this.maskTokens};
    },
    maskTokens() {
      return {
        'F': {
          pattern: this.pattern,
        }
      };
    },
    pattern() {
      if (this.documentType === 'PASSPORT') {
        return /\d/;
      }
      return /[0-9a-zа-я]/i;
    },
    rules() {
      if (this.documentType === 'PASSPORT') {
        return {length: 6};
      }
      return {};
    }
  },
}
</script>
