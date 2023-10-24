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
import RulesMixin from "@app/components/_ui/Specific/mixins/rules";
import _ from "lodash";
import {BidTypeEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "YoBidTypes",

  components: {YoSelect},
  mixins: [RulesMixin],
  props: {
    value: {
      required: true,
    },
  },
  data() {
    return {
      list: _.map(BidTypeEnum.list(), item => ({label: item.title, value: item.id}))
    }
  },
  methods: {
    input(value) {
      this.$emit('input', parseInt(value));
      this.$emit('change', parseInt(value));
    }
  }
}
</script>
