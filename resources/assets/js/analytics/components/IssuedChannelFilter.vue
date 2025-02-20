<template>
  <div>
    <yo-multi-select
      v-model="items"
      :multiple="true"
      :options="options"
      @input="selected"
      option-key="label"
      placeholder="Банк/портал"
      value-key="value"
    />
  </div>
</template>

<script>

import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import {DealIssuedChannel} from "@app/modules/CRM/Enum/EnumList";

export default {
  name: "IssuedChannelFilter",
  components: {YoMultiSelect},
  data() {
    return {
      items: [],
      options: DealIssuedChannel.forSelect(),
    };
  },
  created() {
    this.loadFilter()
  },
  methods: {
    selected() {
      localStorage.setItem('analytics.filter.issued-channel', JSON.stringify(this.items));
      this.emit()
    },
    loadFilter() {
      const items = localStorage.getItem('analytics.filter.issued-channel')
        ? JSON.parse(localStorage.getItem('analytics.filter.issued-channel'))
        : this.items;
      this.items = items.filter(item => !!this.options.find(o => o.value === item.value))
      this.emit()
    },
    emit() {
      this.$emit('change', {
        issuedTypes: this.items.map(item => item.value)
      })
    },
  },
}
</script>
