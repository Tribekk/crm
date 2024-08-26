<template>
  <smart-filter
    @change="filterChange"
    :list="filterList"
    :disabled="isLoading"
    ref="smartFilter"
    name="crm.tasks"
  />
</template>

<script>

import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import {mapActions, mapGetters, mapMutations} from "vuex";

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
      typesForSelect: 'tasks/typesForSelect',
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
          options: this.typesForSelect,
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
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return;
      }
      this.fillFilter({...value})
      this.loadTasks();
    },
  },
}
</script>

<style scoped lang="scss">

</style>
