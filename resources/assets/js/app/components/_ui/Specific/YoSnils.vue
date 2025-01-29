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
