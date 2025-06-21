<template>
  <div class="deals-filter-section">
    <div class="section-title">{{ title }}</div>
    <div
      class="section-field"
      v-for="(item) in filter"
      :key="item.label"
    >
      <template v-if="item.type === 'MultiSelect'">
        <multi-select
          v-if="item.options.length > 0"
          v-model="item.value"
          :disabled="loading"
          :multiple="true"
          :options="item.options"
          customClass="multiselect-sm nowrap w-full"
          option-key="label"
          :placeholder="item.label"
          value-key="value"
          @input="filterOnChange"
        />
      </template>
      <currency-range
        v-else-if="item.type === 'CurrencyRange'"
        v-model="item.value"
        :disabled="loading"
        :placeholder="item.label"
        customClass="w-full"
        @input="filterOnChange"
      />
      <date-range
        v-else-if="item.type === 'DateRange'"
        v-model="item.value"
        :disabled="loading"
        :placeholder="item.label"
        customClass="w-full"
        @input="filterOnChange"
      />
      <input
        v-else-if="item.type === 'String'"
        v-model="item.value"
        :disabled="loading"
        autocomplete="off"
        class="form-control w-full"
        :placeholder="item.label"
        type="text"
        @input="filterOnChange"
      >
      <yo-checkbox
        v-else-if="item.type === 'CheckBox'"
        v-model="item.value"
        :disabled="loading"
        :label="item.label"
        @input="filterOnChange"
      />
    </div>
  </div>
</template>

<script>

import DateRange from "@app/components/_ui/DateRange.vue";
import MultiSelect from "@/js/api/components/MultiSelect.vue";
import CurrencyRange from "@app/components/_ui/CurrencyRange.vue";
import YoCheckbox from "@app/components/_ui/YoCheckbox.vue";

export default {
  name: "DealsFilterSection",
  components: {YoCheckbox, CurrencyRange, DateRange, MultiSelect},
  props: {
    title: {
      type: String,
      required: true,
    },
    filter: {
      type: Array,
      required: true,
    },
    loading: {
      type: Boolean,
      default: false,
    },
  },
  methods: {
    filterOnChange() {
      this.$emit('change', this.prepareFilter)
    },
  },
}
</script>

<style scoped lang="scss">

.text-sm {
  font-size: 0.875rem;
}

.text-gray-400 {
  color: #999;
}

.deals-filter-section {
  margin-bottom: 1.5rem;

  .section-title {
    font-size: 0.875rem;
    color: #999;
    margin-bottom: 0.75rem;
  }

  .section-field + .section-field {
    margin-top: 1rem;
  }

  .form-control {
    border-radius: 12px;
    border: 1px solid #ddd;
    background-color: #fff;
    padding: 0.5rem 1rem;
    color: #1a1a1a;
    font-family: 'Inter', sans-serif;

    &:focus {
      border-color: #4caf50;
      outline: none;
    }
  }
}

</style>
