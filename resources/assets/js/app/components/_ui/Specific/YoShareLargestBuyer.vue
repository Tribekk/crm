<template>
  <yo-select
    v-bind="$attrs"
    @input="e => $emit('input', e.target.value)"
    @focus="$emit('focus')"
    @blur="$emit('blur')"
    :value="value"
    :list="list"
  />

</template>

<script>
import YoSelect from "@app/components/_ui/YoSelect.vue";

export default {
  name: "YoShareLargestBuyer",
  components: {YoSelect},
  props: {
    value: {
      required: true,
    }
  },
  data() {

    return {
      list: [
        {
          label: 'Не определено',
          value: 'Не определено'
        },
        {
          label: '>=50',
          value: '>=50'
        },
        {
          label: '>=35 & <50',
          value: '>=35 & <50'
        },
        {
          label: '>=20 & <35',
          value: '>=20 & <35'
        },
        {
          label: '<20',
          value: '<20'
        },
      ]
    }
  }
}
</script>
