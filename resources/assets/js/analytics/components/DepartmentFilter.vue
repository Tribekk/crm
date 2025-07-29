<template>
  <div>
    <yo-multi-select
      v-model="departments"
      :multiple="true"
      :options="options"
      @input="selected"
      option-key="label"
      placeholder="Отдел"
      value-key="value"
    />
  </div>
</template>

<script>

import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import ApiUserService from "@/js/api/UserService";
import {objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "DepartmentFilter",
  components: {YoMultiSelect},
  data() {
    return {
      departments: [],
      options: [],
    };
  },
  async created() {
    await this.loadOptions()
    this.loadFilter()
  },
  methods: {
    async loadOptions() {
      const response = await ApiUserService.getLeaderUsers()
      this.options = Object.values(response ?? []).map(item => {
        return {value: item.department.id, label: item.department.title};
      })
    },
    selected() {
      remember('analytics.filter.departments', this.departments)
      this.emit()
    },
    loadFilter() {
      const departments = objectStorage('analytics.filter.departments', this.departments)
      this.departments = departments.filter(item => !!this.options.find(o => o.value === item.value))
      this.emit()
    },
    emit() {
      this.$emit('change', {
        departments: this.departments.map(item => item.value)
      })
    },
  },
}
</script>
