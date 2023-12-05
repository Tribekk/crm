<template>
  <div class="form-group">
    <label v-if="label">
      {{ label }}
    </label>
    <select
      v-model="modelValue"
      @change="onChange"
      class="form-select"
    >
      <option 
        v-if="withAllOption"
        :value="null"
      >
        За всё время
      </option>
      <option
        v-for="year in years" :key="year.id"
        :value="year"
      >
        {{ year }}
      </option>

    </select>
  </div>
</template>

<script>

export default {
  name: "Year",
  props: {
    value: {
      required: false,
      type: Number,
    },
    withAllOption: {
      type: Boolean,
      default: false,
    },
    label: {
      type: String,
      default: 'Год',
    }
  },
  data() {
    return {
      startYear: 2020,
      modelValue: null,
    }
  },
  computed: {
    currentYear() {
      return new Date().getFullYear();
    },
    years() {
      const result = [];
      for (let year = this.startYear; year <= this.currentYear; year++) {
        result.push(year);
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
