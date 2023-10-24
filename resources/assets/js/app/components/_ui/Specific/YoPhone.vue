<template>
  <yo-input
    v-bind="$attrs"
    v-mask="mask"
    v-on="$listeners"
    :value="value"
    :placeholder="placeholder"
  />
</template>

<script>
import YoInput from "@app/components/_ui/YoInput.vue";
import {mask} from 'vue-the-mask';
import RulesMixin from '@app/components/_ui/Specific/mixins/rules';

export default {
  name: "YoPhone",
  directives: {mask},
  mixins: [RulesMixin],
  components: {YoInput},
  props: {
    value: {
      required: true,
    },
    placeholder: {
      required: false,
      default: 'Введите номер телефона',
    }
  },
  computed: {
    mask() {
      return ['+7 (###) ### ## ##'];
    },
    rules() {
      return {regex: /\+7\s\(\d{3}\)\s\d{3}\s\d{2}\s\d{2}/};
    },
  },
}
</script>
