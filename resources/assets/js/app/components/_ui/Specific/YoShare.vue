<template>
  <yo-input
    v-model="model"
    v-bind="$attrs"
    @focus="$emit('focus')"
    @blur="$emit('blur')"
    :placeholder="placeholder"
    type="number"
    max="100"
    min="0"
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
