<template>
  <div class="form-group">
    <label>{{ label }}</label>
    <select
      v-model="modelValue"
      @change="onChange"
      :disabled="disabled"
      class="form-select"
    >
      <option
        v-if="withAllOption"
        :value="null"
      >
        За весь год
      </option>
      <option
        v-for="month in months" :key="month.id"
        :value="month.id"
      >
        {{ month.title }}
      </option>

    </select>
  </div>
</template>

<script>
import { localeMonthList } from "@app/util/helper";

export default {
  name: "Month",
  props: {
    value: {
      required: false,
      type: Number,
    },
    disabled: {
      type: Boolean,
      default: false,
    },
    withAllOption: {
      type: Boolean,
      default: false,
    },
    label: {
      type: String,
      default: 'Месяц',
    }
  },
  data() {
    return {
      modelValue: null
    }
  },
  computed: {
    currentYear() {
      return new Date().getFullYear();
    },
    currentMonth() {
      return new Date().getMonth() + 1;
    },
    months() {
      const result = [];

      for (const month of localeMonthList()) {
        if (this.modelValue === this.currentYear) {
          if (month.id > this.currentMonth) {
            break;
          }
        }
        result.push(month);
      }

      return result;
    },
  },
  watch: {
    value: {
      immediate: true,
      handler(newValue) {
        this.modelValue = newValue;
      }
    }
  },
  methods: {
    onChange(event) {
      const value = event.target.value ? +event.target.value : null
      this.$emit('input', value)
    }
  }
}
</script>

<style scoped>

</style>
