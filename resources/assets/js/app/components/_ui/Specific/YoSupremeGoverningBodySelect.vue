<template>
  <yo-select
    v-bind="$attrs"
    @input="input"
    :value="value"
    :list="list"
  />
</template>

<script>
import YoSelect from "@app/components/_ui/YoSelect.vue";
import RulesMixin from "@app/components/_ui/Specific/mixins/rules";
import _ from "lodash";
import {SupremeGoverningBodyEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "YoSupremeGoverningBodySelect",
  components: {YoSelect},
  mixins: [RulesMixin],
  props: {
    value: {
      required: true,
    },
  },
  data() {
    return {
      list: _.map(SupremeGoverningBodyEnum.list(), item => ({label: item.title, value: item.id}))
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
