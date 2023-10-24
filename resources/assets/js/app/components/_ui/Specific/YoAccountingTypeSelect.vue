<template>
  <yo-select
    v-bind="$attrs"
    v-on="$listeners"
    :value="value"
    :list="list"
  />

</template>

<script>
import YoSelect from "@app/components/_ui/YoSelect.vue";
import _ from "lodash";
import {AccountingTypeEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "YoAccountingTypeSelect",
  components: {YoSelect},
  props: {
    value: {
      required: true,
    }
  },
  data() {
    return {
      list: _.map(AccountingTypeEnum.list(), item => ({label: item.title, value: item.id}))
    }
  }
}
</script>
