<template>
  <div class="content">
    <smart-filter
      @change="filterChange"
      :list="filterList"
      :disabled="isTaskListLoading"
      ref="smartFilter"
      name="crm.tasks"
    />
    <div class="flex justify-space-between mt-2">
      <div class="flex gap-2">
        <div class="btn-group w-auto">
          <yo-button
            @click="changeListType('all')"
            :class-list="{'btn-primary' : listType === 'all'}"
            label="Все задачи"
          />
          <yo-button
            @click="changeListType('asResponsible')"
            :class-list="{'btn-primary' : listType === 'asResponsible'}"
            label="Я исполнитель"
          />
          <yo-button
            @click="changeListType('asAuthor')"
            :class-list="{'btn-primary' : listType === 'asAuthor'}"
            label="Я автор"
          />
        </div>
        <div>
          <div class="btn-group w-auto">
            <yo-button
              @click="changeViewType('list')"
              :class-list="{'btn-primary' : isListView}"
              label="Список"
            />
            <yo-button
              @click="changeViewType('calendar-month')"
              :class-list="{'btn-primary' : isMonthCalendarView}"
              label="Месяц"
            />
          </div>
        </div>
      </div>

      <yo-button
        @click="showAddTaskModal"
        label="Добавить задачу"
      />
    </div>

    <div class="mt-4">
      <list
        v-if="isListView"
      />

      <calendar-month
        v-if="isMonthCalendarView"
      />
    </div>

    <new-task ref="createTaskModal"/>
  </div>
</template>
<script>
import {priceFilter, dateTimeFilter} from "@app/util/filters";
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

export default {
  name: "Tasks",
  components: {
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

      if (this.listType === 'all' || this.listType === 'asAuthor') {
        list.responsibleFio = {
          label: 'Исполнитель',
          value: 'responsibleFio'
        }
      }

      if (this.listType === 'all' || this.listType === 'asResponsible') {
        list.authorFio = {
          label: 'Автор',
          value: 'authorFio'
        }
      }

      if (this.isListView) {
        list = {
          ...list,
          ...{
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
      listType: 'all',
      viewType: 'list',
      viewTypes: ['list', 'calendar-month'],
      statuses: [],
      states: [],
    }
  },
  async mounted() {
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
      prepareCriteriaForCalendarView: 'tasks/prepareCriteriaForCalendarView',
      prepareCriteriaForListView: 'tasks/prepareCriteriaForListView',
      prepareCriteriaForListType: 'tasks/prepareCriteriaForListType',
    }),
    ...mapActions({
      loadTasks: 'tasks/loadTasks',
      loadTypes: 'tasks/loadTypes',
      loadTasksAsResponsible: 'tasks/loadTasksAsResponsible',
      loadTasksAsAuthor: 'tasks/loadTasksAsAuthor',
    }),
    filterChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return;
      }
      this.fillFilter({...value})
      this.loadTasks();
    },
    showTaskModal() {
      this.$refs.taskModal.show()
    },
    showAddTaskModal() {
      this.$refs.createTaskModal.show()
    },
    hideTaskModal() {
      this.$refs.taskModal.hide()
    },
    changeListType(type) {
      this.listType = type
      this.$refs.smartFilter.clearFilter()

      this.prepareCriteriaForListType(type)

      if (type === 'asResponsible') {
        this.loadTasksAsResponsible()
      } else if (type === 'asAuthor') {
        this.loadTasksAsAuthor()
      } else {
        this.loadTasks()
      }

    },
    changeViewType(type) {
      this.viewType = type

      this.$refs.smartFilter.clearFilter()
      if (this.isMonthCalendarView) {
        this.prepareCriteriaForCalendarView(new Date())
      } else if (this.isListView) {
        this.prepareCriteriaForListView()
        this.loadTasks()
      }
    },
  },
}
</script>

<style scoped lang="scss">
@import "./_styles/style";
</style>
