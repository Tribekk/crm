<template>
  <yo-select
    v-model="model"
    v-bind="$attrs"
    @focus="$emit('focus')"
    @blur="$emit('blur')"
    :list="list"
  />

</template>

<script>
import YoSelect from "@app/components/_ui/YoSelect.vue";

export default {
  name: "YoTermWorkWithBank",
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
          label: 'Не определено',
          value: 'Не определено'
        },
        {
          label: 'Менее 1 года',
          value: '<= 1'
        },
        {
          label: 'От 1 до 3-х лет',
          value: '>1 & <=3'
        },
        {
          label: 'Более 3-х лет',
          value: '>3'
        },
      ]
    }
  }
}
</script>
