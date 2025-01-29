<template>
  <div class="content">
    <task-dashboards/>
    <smart-filter
      ref="smartFilter"
      :disabled="isTaskListLoading"
      :list="filterList"
      class="mt-4"
      name="crm.tasks"
      @change="filterChange"
    />
    <div class="flex justify-space-between mt-2">
      <div class="flex gap-2">
        <div class="btn-group w-auto">
          <yo-button
            :class-list="{'btn-primary' : listType === 'all'}"
            label="Все"
            @click="changeListType('all')"
          />
          <yo-button
            :class-list="{'btn-primary' : listType === 'asResponsible'}"
            label="Я исполнитель"
            @click="changeListType('asResponsible')"
          />
          <yo-button
            :class-list="{'btn-primary' : listType === 'asAuthor'}"
            label="Я автор"
            @click="changeListType('asAuthor')"
          />
        </div>
        <div>
          <div class="btn-group w-auto">
            <yo-button
              :class-list="{'btn-primary' : isListView}"
              label="Список"
              @click="changeViewType('list')"
            />
            <yo-button
              :class-list="{'btn-primary' : isMonthCalendarView}"
              label="Месяц"
              @click="changeViewType('calendar-month')"
            />
          </div>
        </div>
      </div>

      <yo-button
        label="Добавить задачу"
        @click="showAddTaskModal"
      />
    </div>

    <div class="mt-4">
      <list v-if="isListView"/>
      <calendar-month v-if="isMonthCalendarView"/>
    </div>

    <new-task ref="createTaskModal"/>
  </div>
</template>
<script>
import {dateTimeFilter, priceFilter} from "@app/util/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import YoButton from "@app/components/_ui/YoButton.vue";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import Task from "@app/modules/CRM/Tasks/Task";
import NewTask from "@app/modules/CRM/Tasks/NewTask";
import {mapActions, mapGetters, mapMutations} from "vuex";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import List from "@app/modules/CRM/Tasks/Pages/List";
import CalendarMonth from "@app/modules/CRM/Tasks/Pages/CalendarMonth";
import _ from 'lodash';
import TaskDashboards from "@app/modules/CRM/Tasks/Pages/_components/TaskDashboards.vue";
import ApiUserService from "@/js/api/UserService";


export default {
  name: "Tasks",
  components: {
    TaskDashboards,
    CalendarMonth,
    List, Task, Modal, YoNumberItemsPerPage, YoPagination, SmartFilter, LineLoader, YoButton, NewTask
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
      listType: 'tasks/listType',
    }),
    query() {
      return this.$route.query
    },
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
        closed24: {
          label: 'Закрытые за 24 часа',
          value: 'closed24',
          type: 'checkbox',
        },
      }

      if (this.listType === 'all' || this.listType === 'asAuthor') {
        list.responsible = {
          label: 'Исполнитель',
          value: 'responsible',
          type: 'multiselect',
          options: this.assignableUsers,
        }
      }

      if (this.listType === 'all' || this.listType === 'asResponsible') {
        list.author = {
          label: 'Автор',
          value: 'author',
          type: 'multiselect',
          options: this.assignableUsers,
        }
      }

      if (this.isListView) {
        list = {
          ...list,
          ...{
            curator: {
              label: 'Куратор',
              value: 'curator',
              type: 'multiselect',
              options: this.curatorsUsers,
            },
            createdAt: {
              label: 'Дата создания',
              value: 'createdAt',
              type: 'date-range',
            },
            plannedDate: {
              label: 'Планируемая дата завершения',
              value: 'plannedDate',
              type: 'date-range',
            },
            finishDate: {
              label: 'Дата завершения',
              value: 'finishDate',
              type: 'date-range',
            },
          }
        }
      }

      return list
    },
    isListView() {
      return this.viewType === 'list'
    },
    isMonthCalendarView() {
      return this.viewType === 'calendar-month'
    },
  },
  data() {
    return {
      statuses: [],
      states: [],
      loadTasksDebounced: _.debounce(this.loadTasks, 150, {trailing: true}),
      assignableUsers: [],
      curatorsUsers: [],
    }
  },
  async mounted() {
    this.fillViewType(this.query.viewType ?? 'list')
    this.fillListType(this.query.listType ?? 'asResponsible')
    await this.loadUsers()
    this.filterSetByQuery()
    await this.loadTypes()
    await this.loadTasks()
  },
  beforeDestroy() {
    this.resetStore()
  },
  methods: {
    ...mapMutations({
      fillFilter: 'tasks/fillFilter',
      fillPage: 'tasks/fillPage',
      resetStore: 'tasks/reset',
      fillListType: 'tasks/fillListType',
      fillViewType: 'tasks/fillViewType',
    }),
    ...mapActions({
      loadTasks: 'tasks/loadTasks',
      loadTypes: 'tasks/loadTypes',
      loadTasksAsResponsible: 'tasks/loadTasksAsResponsible',
      loadTasksAsAuthor: 'tasks/loadTasksAsAuthor',
    }),
    filterSetByQuery() {
      if (Object.values(this.query).length === 0) return
      this.changeListType('all')
      this.$refs.smartFilter.queryFilter(this.query);
    },
    async loadUsers() {
      this.assignableUsers = (await ApiUserService.getAssignableUsers()).map(state => {
        return {label: state.fio, value: state.id};
      });
      this.curatorsUsers = (await ApiUserService.getCuratorsUsers()).map(state => {
        return {label: state.fio, value: state.id};
      });
    },
    loadTasksWithDebounce() {
      this.loadTasksDebounced()
    },
    filterChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return;
      }
      this.fillFilter({...value})
      this.loadTasksWithDebounce();
    },
    showAddTaskModal() {
      this.$refs.createTaskModal.show()
    },
    changeListType(type) {
      this.$router.push({name: 'tasks', query: {...this.$route.query, ...{listType: type}}})
      this.fillListType(type)
      this.$refs.smartFilter.clearFilter()
      this.loadTasksWithDebounce()
    },
    changeViewType(type) {
      this.$router.push({name: 'tasks', query: {...this.$route.query, ...{viewType: type}}})
      this.fillViewType(type)
      this.$refs.smartFilter.clearFilter()
      this.loadTasksWithDebounce()
    },
  },
}
</script>

<style lang="scss" scoped>
.dashboard {
  .dashboard-item {
    min-height: 300px;
  }
}
</style>
