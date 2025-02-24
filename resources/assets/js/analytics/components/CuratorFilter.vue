<template>
  <div>
    <yo-multi-select
      v-model="users"
      :multiple="true"
      :options="options"
      @input="selected"
      option-key="label"
      placeholder="Куратор"
      value-key="value"
    />
  </div>
</template>

<script>

import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import ApiUserService from "@/js/api/UserService";

export default {
  name: "CuratorFilter",
  components: {YoMultiSelect},
  data() {
    return {
      users: [],
      options: [],
    };
  },
  async created() {
    await this.loadOptions()
    this.loadFilter()
  },
  methods: {
    async loadOptions() {
      const response = await ApiUserService.getCuratorUsers()
      this.options = Object.values(response ?? []).map(item => {
        return {value: item.id, label: item.fio};
      })
    },
    selected() {
      localStorage.setItem('analytics.filter.curators', JSON.stringify(this.users));
      this.emit()
    },
    loadFilter() {
      const users = localStorage.getItem('analytics.filter.curators')
        ? JSON.parse(localStorage.getItem('analytics.filter.curators'))
        : this.users;
      this.users = users.filter(item => !!this.options.find(o => o.value === item.value))
      this.emit()
    },
    emit() {
      this.$emit('change', {
        curators: this.users.map(item => item.value)
      })
    },
  },
}
</script>
