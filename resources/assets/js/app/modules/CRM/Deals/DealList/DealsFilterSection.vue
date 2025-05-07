<template>
  <div>
    <div class="text-sm text-gray-400">{{ title }}</div>
    <div class="mt-2" v-for="(item) in filter">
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
        class="form-control form-control-sm w-full"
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

export default {
  name: "DealsFilterSection",
  components: {CurrencyRange, DateRange, MultiSelect},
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
