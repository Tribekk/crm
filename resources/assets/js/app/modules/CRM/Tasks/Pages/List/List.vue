<template>
  <div class="mt-4">
    <table-management
      ref="taskTableManagement"
      :columnsList="columnsList"
      :defaultColumnsList="columns"
      :filterList="filterList"
      :disabled="isTaskListLoading"
      class="mt-4"
      name="crm.tasks"
      @columns="columnsChange"
      @filter="filterChange"
    />
    <!-- Быстрый фильтр -->
    <task-filter @change="taskFilterChange" ref="taskFilter" :disabled="isTaskListLoading" />

    <template v-if="!isTaskListLoading">
      <template v-if="isEmpty">
        <div class="alert alert-secondary">
          Не найдено ни одной задачи для заданных параметров фильтрации. Вы можете
          <button
            class="btn btn-sm mx-2"
            label="очистить фильтр"
            @click="clearFilter"
          >
            очистить фильтр
          </button>
        </div>
      </template>
      <template v-else>
        <div class="text-right mb-2 text-gray-400">
          Всего {{ pagination.total }} на {{ timeDeviation(stat.estimateInMinutes * 60) }}
        </div>
        <div class="overflow-x-auto px-2">
          <table class="table table-report table-agents max-md:table-adaptive sm:mt-2">
            <thead>
            <tr>
              <th v-for="column in columns">
                {{ column.label }}
              </th>
            </tr>
            </thead>
            <tbody>
            <tr
              v-for="(task) in tasks" class="cursor-pointer danger"
              @click="openTask(task)"
              :class="{'through': task.status === TaskStatus.FINISHED.id}"
            >
              <td v-for="column in columns">
                <span v-if="!!column.map" v-html="column.map(task)"/>
                <span v-else></span>
              </td>
            </tr>
            </tbody>
          </table>
        </div>
        <div class="flex flex-col sm:flex-row justify-space-between mb-2">
          <yo-pagination
            v-model="pagination.page"
            :pageCount="pagination.lastPage"
            class="intro-y"
            @input="pageChange"
          />
          <yo-number-items-per-page
            v-model="pagination.itemsPerPage"
            @input="perPageChange"
          />
        </div>
      </template>
    </template>
  </div>
</template>

<script>
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import {mapActions, mapGetters, mapMutations} from "vuex";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import moment from "moment/moment";
import {dateTimeFilter, moreTextFilter, priceFilter, timeDeviation} from "@/js/api/filters/filters";
import TaskStatusBadge from "@app/modules/CRM/_components/TaskStatusBadge.vue";
import {integerStorage, remember} from "@/js/api/utils/storage";
import TaskFilter from "@app/modules/CRM/Tasks/Pages/_components/TaskFilter.vue";
import _ from "lodash";
import TableManagement from "@app/components/_ui/TableManagement/TableManagement.vue";

export default {
  name: "List",
  components: {TableManagement, TaskFilter, TaskStatusBadge, YoNumberItemsPerPage, YoPagination},
  filters: {
    priceFilter,
    dateTimeFilter,
  },
  data() {
    return {
      smartFilter: {},
      taskFilter: {},
      columns: [
        {label: 'Текст задачи', value: 'message', map: task => this.moreTextFilter(task.message)},
        {label: 'Автор', value: 'author', map: task => task.author.fio},
        {label: 'Исполнитель', value: 'responsibleUser', map: task => task.responsibleUser.fio},
        {label: 'Компания', value: 'companyTitle', map: task => task.companyTitle},
        {label: 'Сделка', value: 'dealTitle', map: task => task.dealTitle},
        {label: 'Статус', value: 'status', map: task => TaskStatus.from(task.status).getTitle()},
        {label: 'Тип', value: 'type', map: task => task.type.title}
      ],
      availableColumns: {
        message: {label: 'Текст задачи', value: 'message', map: task => this.moreTextFilter(task.message)},
        author: {label: 'Автор', value: 'author', map: task => task.author.fio},
        responsibleUser: {label: 'Исполнитель', value: 'responsibleUser', map: task => task.responsibleUser.fio},
        curator: {label: 'Куратор', value: 'curator', map: task => task.curators.fio},
        companyTitle: {label: 'Компания', value: 'companyTitle', map: task => task.companyTitle},
        dealTitle: {label: 'Сделка', value: 'dealTitle', map: task => task.dealTitle},
        status: {label: 'Статус', value: 'status', map: task => TaskStatus.from(task.status).getTitle()},
        type: {label: 'Тип', value: 'type', map: task => task.type.title},
        createdDate: {
          label: 'Дата создания',
          value: 'createdDate',
          map: task => moment(task.createdDate).format('DD.MM.YYYY HH:mm:ss')
        },
        plannedDate: {
          label: 'Плановая дата',
          value: 'plannedDate',
          map: task => !!task.plannedDate ? moment(task.plannedDate).format('DD.MM.YYYY HH:mm:ss') : '-'
        },
        plannedStartDate: {
          label: 'Плановая дата взятия',
          value: 'plannedStartDate',
          map: task => !!task.plannedStartDate ? moment(task.plannedStartDate).format('DD.MM.YYYY HH:mm:ss') : '-'
        },
        plannedFinishDate: {
          label: 'Плановая дата завершения',
          value: 'plannedFinishDate',
          map: task => !!task.plannedFinishDate ? moment(task.plannedFinishDate).format('DD.MM.YYYY HH:mm:ss') : '-'
        },
        responsibleDate: {
          label: 'Дата постановки',
          value: 'responsibleDate',
          map: task => !!task.responsibleDate ? moment(task.responsibleDate).format('DD.MM.YYYY HH:mm:ss') : '-'
        },
        startDate: {
          label: 'Дата начала',
          value: 'startDate',
          map: task => !!task.startDate ? moment(task.startDate).format('DD.MM.YYYY HH:mm:ss') : '-'
        },
        finishDate: {
          label: 'Дата завершения',
          value: 'finishDate',
          map: task => !!task.finishDate ? moment(task.finishDate).format('DD.MM.YYYY HH:mm:ss') : '-'
        },
        estimateInMinutes: {
          label: 'Оценка',
          value: 'estimateInMinutes',
          map: task => !!task.estimateInMinutes ? this.timeDeviation(task.estimateInMinutes * 60) : '-'
        },
        timeSpentString: {
          label: 'Затраченное время',
          value: 'timeSpentString',
          map: task => task.timeSpentString
        },
        countedTimeSpentString: {
          label: 'Учтённое время',
          value: 'countedTimeSpentString',
          map: task => task.countedTimeSpentString
        },
        notifications: {
          label: 'Уведомления',
          value: 'notifications',
          map: task => {
            let notifications = '<div class="flex items-center gap-2">';
            if (!task.isClosed24) {
              notifications += '<div class="badge badge-danger badge-circle" title="не закрыта за 24 часа">24ч</div>';
            }
            if (task.isOverdue) {
              notifications += '<i class="pi pi-stopwatch text-danger" title="просрочена по таймеру"></i>';
            } else if(task.isLittle) {
              notifications += '<i class="pi pi-stopwatch text-warning" title="остается мало времени на исполнение"></i>';
            }
            return notifications + '</div>';
          }
        },
        urgency: {
          label: 'Срочность',
          value: 'urgency',
          map: task => {
            if (!task.isUrgency) return ''
            return '<div class="badge badge-warning">срочно</div>'
          }
        },
      },
      debounced: _.debounce(() => {
        if (!this.autoLoad) return
        this.loadTasks()
      }, 500, {trailing: true}),
      silentDebounced: _.debounce(() => {
        if (!this.autoLoad) return
        this.loadTasks(true)
      }, 500, {trailing: true}),
      TaskStatus,
      autoLoad: true,
    }
  },
  computed: {
    ...mapGetters({
      tasks: 'tasks/tasks',
      stat: 'tasks/stat',
      pagination: 'tasks/pagination',
      isTaskNonViewed: 'common/isTaskNonViewed',
      isTaskListLoading: 'tasks/isTaskListLoading',
      userEmployees: 'list/userEmployees',
      userCurators: 'list/userCurators',
      taskTypes: 'list/taskTypes',
    }),
    assignableUsers() {
      return this.userEmployees.map(state => {
        return {label: state.fio, value: state.id};
      })
    },
    isEmpty() {
      return this.tasks.length === 0;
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
          label: item.label, value:
          item.value
        };
      });
    },
    filterList() {
      return  {
        statuses: {
          label: 'Статус',
          value: 'statuses',
          type: 'multiselect',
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
    this.fillItemsPerPage(integerStorage('crm.tasks.perPage', this.pagination.itemsPerPage))
    this.fillPage(integerStorage('crm.tasks.page', this.pagination.page))
    this.autoLoad = true;
    await this.loadTasks();
    setInterval(() => this.silentDebounced(), 60000)
  },
  destroyed() {
    this.autoLoad = false;
  },
  methods: {
    ...mapMutations({
      fillFilter: 'tasks/fillFilter',
      fillItemsPerPage: 'tasks/fillItemsPerPage',
      fillPage: 'tasks/fillPage',
    }),
    ...mapActions({
      loadTasks: 'tasks/loadTasks',
    }),
    openTask(task) {
      this.$router.push({name: 'task', params: {id: task.id}})
    },
    moreTextFilter(v) {
      return moreTextFilter(v, 50);
    },
    columnsChange(value) {
      this.columns = Object.values(value).filter(item => !!this.availableColumns[item.value].map).map(item => {
        return {
          label: item.label,
          value: item.value,
          map: this.availableColumns[item.value].map
        };
      });
    },
    filterChange(value) {
      if (_.isEqual(value, this.smartFilter)) {
        return;
      }
      this.smartFilter = { ...value };
      this.fillFilter({...value, ...this.taskFilter})
      this.pagination.page = 1;
      remember('crm.tasks.page', this.pagination.page)
      this.debounced();
    },
    taskFilterChange(value) {
      if (_.isEqual(value, this.taskFilter)) {
        return;
      }
      this.taskFilter = { ...value };
      this.fillFilter({...this.smartFilter, ...value})
      this.pagination.page = 1;
      remember('crm.tasks.page', this.pagination.page)
      this.debounced();
    },
    clearFilter() {
      this.$refs.taskFilter.clearFilter()
      this.$refs.taskTableManagement.clearFilter()
    },
    filterSetByQuery() {
      if (!this.hasFilterQuery) return false;
      this.page = 1;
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
    pageChange() {
      this.loadTasks()
      remember('crm.tasks.page', this.pagination.page)
    },
    perPageChange(value) {
      this.fillPage(1)
      this.fillItemsPerPage(value)
      this.loadTasks()
      remember('crm.tasks.perPage', value);
      remember('crm.tasks.page', this.pagination.page);
    },
  },
}
</script>
