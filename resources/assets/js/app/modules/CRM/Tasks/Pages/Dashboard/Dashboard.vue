<template>
  <div class="mt-4">
    <table-management
      ref="taskTableManagement"
      :columnsList="columnsList"
      :defaultColumnsList="columns"
      :filterList="filterList"
      :disabled="!loading"
      class="mt-4"
      name="crm.tasks.dashboard"
      @columns="columnsChange"
      @filter="filterChange"
    />
    <!-- Быстрый фильтр -->
    <task-filter
      @change="taskFilterChange"
      ref="taskFilter"
      :disabled="!loading"
      :showStatus="false"
    />
    <div v-if="loading" class="content-wrapper overflow-x-auto mt-6">
      <div class="tasks-list mt-2 scroll-top">
        <div class="flex gap-5">
          <tasks-column
            v-for="tasksByStatus in tasks"
            v-if="showStatuses.includes(tasksByStatus.status.id)"
            :key="tasksByStatus.status.id"
            :value="tasksByStatus"
            :stats="stats"
            @openTask="openTask"
            @scroll="scroll"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {TaskStatus} from "@/js/api/Enums/EnumList";
import moment from "moment/moment";
import {dateTimeFilter, moreTextFilter, priceFilter, timeDeviation} from "@/js/api/filters/filters";
import TaskStatusBadge from "@app/modules/CRM/_components/TaskStatusBadge.vue";
import TaskFilter from "@app/modules/CRM/Tasks/Pages/_components/TaskFilter.vue";
import _ from "lodash";
import TableManagement from "@app/components/_ui/TableManagement/TableManagement.vue";
import ApiUserService from "@/js/api/UserService";
import TaskService from "@/js/api/Tasks/TaskService";
import TasksColumn from "@app/modules/CRM/Tasks/Pages/Dashboard/TasksColumn.vue";
import {mapGetters} from "vuex";

export default {
  name: "Dashboard",
  components: {TasksColumn, TableManagement, TaskFilter, TaskStatusBadge},
  filters: {
    priceFilter,
    dateTimeFilter,
  },
  data() {
    return {
      loading: false,
      tasks: {},
      stats: {},
      filter: {},
      smartFilter: {},
      taskFilter: {},
      columns: Object.values(TaskStatus).map(status => {
        return { label: status.title, value: status.id}
      }),
      availableColumns: TaskStatus,
      debounced: _.debounce(() => {
        if (!this.autoLoad) return
        this.reload()
      }, 500, {trailing: true}),
      silentDebounced: _.debounce(() => {
        if (!this.autoLoad) return
        this.silentReload()
      }, 500, {trailing: true}),
      statusLoading: {},
      TaskStatus,
      autoLoad: true,
    }
  },
  computed: {
    ...mapGetters({
      userEmployees: 'list/userEmployees',
      userCurators: 'list/userCurators',
      taskTypes: 'list/taskTypes',
    }),
    assignableUsers() {
      return this.userEmployees.map(state => {
        return {label: state.fio, value: state.id};
      })
    },
    query() {
      return this.$route.query
    },
    hasFilterQuery() {
      return Object.values(this.filterList).filter(item => !!this.query[item.value]).length !== 0
    },
    columnsList() {
      return Object.values(this.availableColumns).map(item => {
        return {
          label: item.title,
          value: item.id
        };
      });
    },
    showStatuses() {
      return this.columns.map(item => item.value)
    },
    filterList() {
      return {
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
        closed24: {
          label: 'Закрытые за 24 часа',
          value: 'closed24',
          type: 'checkbox',
        },
        author: {
          label: 'Автор',
          value: 'author',
          type: 'multiselect',
          options: this.assignableUsers,
        },
        responsible: {
          label: 'Исполнитель',
          value: 'responsible',
          type: 'multiselect',
          options: this.assignableUsers,
        },
        hasEstimate: {
          label: 'Оценка дана',
          value: 'hasEstimate',
          type: 'checkbox',
        },
        hasPlannedFinishDate: {
          label: 'Планируемая дата завершения расчитана',
          value: 'hasPlannedFinishDate',
          type: 'checkbox',
        },
        curator: {
          label: 'Куратор',
          value: 'curator',
          type: 'multiselect',
          options: this.userCurators.map(state => {
            return {label: state.fio, value: state.id};
          }),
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
        hasError: {
          label: 'С ошибками',
          value: 'hasError',
          type: 'checkbox',
        },
      }
    },
  },
  async mounted() {
    this.$store.dispatch('list/loadUserEmployees')
    this.$store.dispatch('list/loadUserCurators')
    this.filterSetByQuery();
    this.autoLoad = true;
    await this.debounced();
    setInterval(this.silentDebounced, 60000)
  },
  destroyed() {
    this.autoLoad = false;
  },
  methods: {
    async reload() {
      this.loading = false;
      this.tasks = await TaskService.getTasksGroupByStatuses(this.filter);
      this.loading = true;
      this.stats = await TaskService.getTasksStatsGroupByStatuses(this.filter);
    },
    async silentReload() {
      this.tasks = await TaskService.getTasksGroupByStatuses(this.filter);
      this.stats = await TaskService.getTasksStatsGroupByStatuses(this.filter);
    },
    openTask(taskId) {
      this.$router.push({name: 'task', params: {id: taskId}})
    },
    async scroll(item) {
      if (this.statusLoading[item.status.id]) return
      this.statusLoading[item.status.id] = true
      const response = await TaskService.getTasksByStatus(item.status.id, item.next, this.filter)
      this.tasks[item.status.id] = {
        ...response[item.status.id],
        tasks: this.tasks[item.status.id].tasks.concat(response[item.status.id].tasks)
      }
      this.statusLoading[item.status.id] = false
    },
    moreTextFilter(v) {
      return moreTextFilter(v, 50);
    },
    columnsChange(value) {
      this.columns = Object.values(value).filter(item => !!this.availableColumns[item.value]);
    },
    filterChange(value) {
      if (_.isEqual(value, this.smartFilter)) {
        return;
      }
      this.smartFilter = {...value};
      this.filter = ({...this.taskFilter, ...value})
      this.debounced();
    },
    taskFilterChange(value) {
      if (_.isEqual(value, this.taskFilter)) {
        return;
      }
      this.taskFilter = {...value};
      this.filter = ({...this.smartFilter, ...value})
      this.debounced();
    },
    clearFilter() {
      this.$refs.taskFilter.clearFilter()
      this.$refs.taskTableManagement.clearFilter()
    },
    filterSetByQuery() {
      if (!this.hasFilterQuery) return false;
      this.$refs.taskTableManagement.queryFilter(this.query)
      this.$refs.taskFilter.queryFilter(this.query)
    },
    timeDeviation(seconds) {
      return timeDeviation(seconds)
    },
    getStateStyle(task) {
      return 'task-badge__' + task.status;
    },
    getPlannedDateStyle(task) {
      if (task.status === TaskStatus.FINISHED.id) {
        if (moment(task.finishDate) >= moment(task.plannedDate)) {
          return 'text-danger';
        }
        return 'text-success';
      }
      if (moment.now() >= moment(task.plannedDate)) {
        return 'text-danger';
      }
      if (moment.duration(moment(task.plannedDate).diff(moment(new Date()))).days() <= 1) {
        return 'text-warning';
      }
      return 'text-gray-400';
    },
    getPlannedDateDuration(task) {
      if (task.status === TaskStatus.FINISHED.id) {
        return '';
      }
      if (moment.now() >= moment(task.plannedDate)) {
        const duration = moment.duration(moment(new Date()).diff(moment(task.plannedDate)));
        return 'Просрочена: '
          + (duration.days() === 0 ? '' : (duration.days() + 'д '))
          + (duration.hours() + 'ч ')
          + (duration.minutes() + 'м');
      }
      const duration = moment.duration(moment(task.plannedDate).diff(moment(new Date())));
      return 'Осталось: '
        + (duration.days() === 0 ? '' : (duration.days() + 'д '))
        + (duration.hours() + 'ч ')
        + (duration.minutes() + 'м');
    },
    getFinishDateDuration(task) {
      if (task.status !== TaskStatus.FINISHED.id) {
        return '';
      }
      return 'Выполнена за: ' + (task.timeSpentString || '0м')
    },
  },
}
</script>

<style lang="scss" scoped>

.tasks-list {
  display: flex;
  gap: 20px;
}

@media (max-width: 480px) {
  .tasks-list {
    overflow-x: scroll;
  }
}
</style>
