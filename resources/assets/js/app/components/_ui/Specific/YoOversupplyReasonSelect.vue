<template>
  <yo-select
    :list="list"
    :value="value"
    v-bind="$attrs"
    @input="input"
  />
</template>

<script>
import YoSelect from "@app/components/_ui/YoSelect.vue";
import RulesMixin from "@app/components/_ui/Specific/mixins/rules";
import _ from "lodash";
import {OversupplyReasonEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "YoOverSupplyReasonSelect",
  components: {YoSelect},
  mixins: [RulesMixin],
  props: {
    value: {
      required: true,
    },
  },
  data() {
    return {
      list: _.map(OversupplyReasonEnum.list(), item => ({label: item.title, value: item.id}))
    }
  },
  methods: {
    input(value) {
      this.$emit('input', value);
      this.$emit('change', value);
    }
  }
}
</script>

<style scoped>

</style>
