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
import {mask} from 'vue-the-mask';
import RulesMixin from '@app/components/_ui/Specific/mixins/rules';

export default {
  name: "YoSnils",
  directives: {mask},
  mixins: [RulesMixin],
  components: {YoInput},
  props: {
    value: {
      required: true,
    },
  },
  computed: {
    mask() {
      return ['###-###-### ##'];
    },
  },
}
</script>
