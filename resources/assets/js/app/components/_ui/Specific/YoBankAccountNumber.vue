<template>
  <yo-input
    v-mask="['####################']"
    :value="value"
    v-bind="$attrs"
    v-on="$listeners"
  />
</template>

<script>
import YoInput from "@app/components/_ui/YoInput.vue";
import {mask} from 'vue-the-mask'
import RulesMixin from '@app/components/_ui/Specific/mixins/rules';

export default {
  name: "YoBankAccountNumber",
  directives: {mask},
  mixins: [RulesMixin],
  components: {YoInput},
  props: {
    value: {
      required: true,
    },
  },
}
</script>
