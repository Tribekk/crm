<template>
  <div>
    <yo-multi-select
      v-model="items"
      :multiple="true"
      :options="options"
      @input="selected"
      option-key="label"
      placeholder="ЛК выдачи"
      value-key="value"
    />
  </div>
</template>

<script>

import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import {DealProfileType} from "@app/modules/CRM/Enum/EnumList";
import {objectStorage} from "@/js/api/utils/storage";

export default {
  name: "ProfileTypeFilter",
  components: {YoMultiSelect},
  data() {
    return {
      items: [],
      options: DealProfileType.forSelect(),
    };
  },
  created() {
    this.loadFilter()
  },
  methods: {
    selected() {
      localStorage.setItem('analytics.filter.profile-type', JSON.stringify(this.items));
      this.emit()
    },
    loadFilter() {
      const items = objectStorage('analytics.filter.profile-type', this.items)
      this.items = items.filter(item => !!this.options.find(o => o.value === item.value))
      this.emit()
    },
    emit() {
      this.$emit('change', {
        profileTypes: this.items.map(item => item.value)
      })
    },
  },
}
</script>
