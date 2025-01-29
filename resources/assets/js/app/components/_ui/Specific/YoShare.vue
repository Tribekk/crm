<template>
  <yo-input
    v-model="model"
    :placeholder="placeholder"
    max="100"
    min="0"
    type="number"
    v-bind="$attrs"
    @blur="$emit('blur')"
    @focus="$emit('focus')"
  />
</template>

<script>
import YoInput from "@app/components/_ui/YoInput.vue";
import RulesMixin from '@app/components/_ui/Specific/mixins/rules';

export default {
  name: "YoShare",
  components: {YoInput},
  mixins: [RulesMixin],

  props: {
    value: {
      required: true,
    },
    placeholder: {
      type: String,
      default: null
    }
  },

  computed: {
    model: {
      get() {
        return this.calculatePercent(this.value);
      },
      set(value) {
        this.$emit('input', this.calculatePercent(value));
      }
    },
  },
  created() {
    this.model = this.calculatePercent(this.value);
  },
  methods: {
    calculatePercent(value) {
      const result = parseFloat(value);
      if (result > 100) {
        return 100;
      }
      return result;
    },
  }
}
</script>
