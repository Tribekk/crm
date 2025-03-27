<template>
  <div>
    <yo-multi-select
      v-model="users"
      :multiple="true"
      :options="options"
      @input="selected"
      option-key="label"
      placeholder="РОП"
      value-key="value"
    />
  </div>
</template>

<script>

import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import ApiUserService from "@/js/api/UserService";
import {objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "LeaderFilter",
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
      const response = await ApiUserService.getLeaderUsers()
      this.options = Object.values(response ?? []).map(item => {
        return {value: item.id, label: item.fio};
      })
    },
    selected() {
      remember('analytics.filter.leaders', this.users)
      this.emit()
    },
    loadFilter() {
      const users = objectStorage('analytics.filter.leaders', this.users)
      this.users = users.filter(item => !!this.options.find(o => o.value === item.value))
      this.emit()
    },
    emit() {
      this.$emit('change', {
        leaders: this.users.map(item => item.value)
      })
    },
  },
}
</script>
