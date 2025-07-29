<template>
  <div>
    <yo-multi-select
      v-model="items"
      :multiple="true"
      :options="options"
      @input="selected"
      option-key="label"
      placeholder="Источник агента"
      value-key="value"
    />
  </div>
</template>

<script>

import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import {objectStorage, remember} from "@/js/api/utils/storage";
import {PlatformType} from "@/js/api/Enums/EnumList";

export default {
  name: "PlatformTypeFilter",
  components: {YoMultiSelect},
  data() {
    return {
      items: [],
      options: PlatformType.forSelect(),
    };
  },
  created() {
    this.loadFilter()
  },
  methods: {
    selected() {
      remember('analytics.filter.platform-type', this.items)
      this.emit()
    },
    loadFilter() {
      const items = objectStorage('analytics.filter.platform-type', this.items)
      this.items = items.filter(item => !!this.options.find(o => o.value === item.value))
      this.emit()
    },
    emit() {
      this.$emit('change', {
        platformTypes: this.items.map(item => item.value)
      })
    },
  },
}
</script>
