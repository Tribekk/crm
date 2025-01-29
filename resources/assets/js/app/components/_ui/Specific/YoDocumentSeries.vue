<template>
  <yo-input
    v-mask="mask"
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
  name: "YoDocumentSeries",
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
        return {mask: 'FFFF', tokens: this.maskTokens};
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
        return {length: 4};
      }
      return {};
    },
  },
}
</script>
