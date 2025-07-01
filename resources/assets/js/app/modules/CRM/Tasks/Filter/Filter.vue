<template>
  <smart-filter
    ref="smartFilter"
    :disabled="isLoading"
    :list="filterList"
    name="crm.tasks"
    @change="filterChange"
  />
</template>

<script>

import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import {mapActions, mapGetters, mapMutations} from "vuex";
import _ from "lodash";

export default {
  name: "Filter",
  components: {SmartFilter},
  props: {
    additionalFilterList: {
      required: false,
      default: () => ({}),
    },
    isLoading: {
      required: true,
    }
  },
  computed: {
    ...mapGetters({
      filter: 'tasks/filter',
      taskTypes: 'list/taskTypes',
    }),
    filterList() {
      let list = {
        status: {
          label: 'Статус',
          value: 'status',
          type: 'select',
          options: TaskStatus.forSelect(),
        },
        type: {
          label: 'Тип задачи',
          value: 'type',
          type: 'select',
          options: this.taskTypes.map(item => ({label: item.title, value: item.id})),
        },
        text: {
          label: 'Текст задачи',
          value: 'text'
        },
      }

      list = {
        ...list,
        ...this.additionalFilterList,
      }

      return list
    },
  },
  methods: {
    ...mapMutations({
      fillFilter: 'tasks/fillFilter',
    }),
    ...mapActions({
      loadTasks: 'tasks/loadTasks',
    }),
    filterChange(value) {
      if (_.isEqual(value, this.filter)) {
        return;
      }
      this.fillFilter({...value})
      this.loadTasks();
    },
  },
}
</script>

<style lang="scss" scoped>

</style>
