<template>
  <div class="content pr-4">
    <div class="flex justify-space-between">
      <div>
        <h1 class="inline-block vertical-align-middle mr-2">Задачи</h1>
        <view-style
          :value="viewType"
          :includes="['table', 'calendar', 'dashboard']"
          class="inline-block vertical-align-middle"
          @change="viewStyleChange"
        />
      </div>
      <div v-if="$store.getters['user/hasPermission']('task.write')" class="text-right">
        <yo-button
          label="Добавить задачу"
          @click="showAddTaskModal"
        />
      </div>
    </div>
    <dashboard v-if="isDashboardView" />
    <list v-if="isTableView"/>
    <calendar-month v-if="isCalendarView"/>
    <new-task ref="createTaskModal"/>
  </div>
</template>
<script>
import {dateTimeFilter, priceFilter} from "@/js/api/filters/filters";
import YoButton from "@app/components/_ui/YoButton.vue";
import NewTask from "@app/modules/CRM/Tasks/NewTask";
import {mapActions, mapGetters, mapMutations} from "vuex";
import List from "@app/modules/CRM/Tasks/Pages/List";
import ViewStyle from "@app/components/_ui/ViewStyle/ViewStyle.vue";
import CalendarMonth from "@app/modules/CRM/Tasks/Pages/CalendarMonth/CalendarMonth.vue";
import Dashboard from "@app/modules/CRM/Tasks/Pages/Dashboard/Dashboard.vue";
import {storage} from "@/js/api/utils/storage";

export default {
  name: "Tasks",
  components: {
    Dashboard,
    CalendarMonth,
    ViewStyle,
    List,
    YoButton,
    NewTask
  },
  filters: {
    priceFilter,
    dateTimeFilter
  },
  computed: {
    ...mapGetters({
      tasks: 'tasks/tasks',
      pagination: 'tasks/pagination',
      filter: 'tasks/filter',
      isTaskListLoading: 'tasks/isTaskListLoading',
      typesForSelect: 'tasks/typesForSelect',
      viewType: 'tasks/viewType',
    }),
    query() {
      return this.$route.query
    },
    isDashboardView() {
      return this.viewType === 'dashboard'
    },
    isTableView() {
      return this.viewType === 'table'
    },
    isCalendarView() {
      return this.viewType === 'calendar'
    },
  },
  data() {
    return {
      statuses: [],
      states: [],
    }
  },
  async mounted() {
    if (this.query.view ?? null) {
      this.fillViewType(this.query.view)
    } else {
      this.fillViewType(storage('crm.tasks.view', 'table'))
    }
    await this.loadTypes()
  },
  beforeDestroy() {
    this.resetStore()
  },
  methods: {
    ...mapMutations({
      resetStore: 'tasks/reset',
      fillViewType: 'tasks/fillViewType',
    }),
    ...mapActions({
      loadTypes: 'tasks/loadTypes',
    }),
    showAddTaskModal() {
      this.$refs.createTaskModal.show()
    },
    viewStyleChange(v) {
      localStorage.setItem('crm.tasks.view', v)
      this.fillViewType(v)
    }
  },
  // watch: {
  //   'query.search': function () {
  //     this.searchFilter = this.query.search ?? null;
  //     this.loadTasksDebounced()
  //   }
  // },
}
</script>
