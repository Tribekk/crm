<template>
  <yo-select
    v-model="model"
    :list="list"
    v-bind="$attrs"
    @blur="$emit('blur')"
    @focus="$emit('focus')"
  />

</template>

<script>
import YoSelect from "@app/components/_ui/YoSelect.vue";

export default {
  name: "YoEmployeesAmount",
  components: {YoSelect},
  props: {
    value: {
      required: true,
    }
  },
  computed: {
    model: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
      }
    }
  },
  data() {
    return {
      list: [
        {
          label: '>50 чел',
          value: '>50 чел'
        },
        {
          label: '10 - 50 чел',
          value: '10 - 50 чел'
        },
        {
          label: '<=10 чел',
          value: '<=10 чел'
        },
      ]
    }
  }
}
</script>
