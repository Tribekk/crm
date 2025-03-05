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

    <div v-if="isEmpty" class="alert alert-secondary mt-4">
      Не найдено ни одной задачи для заданных параметров фильтрации. Вы можете
      <yo-button
        class="btn btn-sm mx-2"
        label="очистить фильтр"
        @click="clearFilter"
      />
    </div>
    <div v-else class="overflow-x-auto -mx-2 p-3 pt-4 task-list">
      <div>
        <div class="text-right mb-2 text-gray-400">
          Найдено задач: {{ pagination.total }}
        </div>
        <router-link
          v-for="(task) in tasks"
          :key="task.id"
          class="box p-5 mb-6 relative task cursor-pointer"
          :class="{'box-danger': task.isOverdue, 'box-shadow-danger': !task.isClosed24 }"
          :to="{name: 'task', params: {id: task.id}}"
          tag="div"
        >
          <div class="flex justify-space-between items-center">
            <div class="text-inherit flex items-center">
              <div class="badge badge-info mr-2 text-lg">
                {{ task.type.title }}
              </div>
              <div v-if="!!task.estimateInMinutes" class="badge badge-success mr-2 text-lg">
                {{ timeDeviation(task.estimateInMinutes * 60) }}
              </div>
              <div class="mr-3 text-sm" :class="getPlannedDateStyle(task)">
                {{ task.status === TaskStatus.FINISHED.id ? getFinishDateDuration(task) : getPlannedDateDuration(task) }}
              </div>
            </div>
            <div class="flex items-center">
              <task-status-badge :status="task.status"/>
              <div v-if="isTaskNonViewed(task.id)" class="badge badge-info ml-1">
                Не просмотрено
              </div>
            </div>
          </div>
          <div class="mt-4 flex items-center gap-4">
            <div v-if="!!task.companyTitle" v-tooltip="'Компания'" class="mt-2 flex items-center">
              <i class="pi pi-building mr-2" />
              {{ task.companyTitle }}
            </div>
            <div v-if="!!task.dealTitle" v-tooltip="'Сделка'" class="mt-2 flex items-center">
              <i class="pi pi-briefcase mr-2" />
              {{ task.dealTitle }}
            </div>
          </div>
          <div class="mt-4 text-sm text-gray-400" v-tooltip="'Автор'">
            {{ task.author.fio }}:
          </div>
          <div class="mt-1 overflow-hidden alert alert-secondary">
            {{ task.message | moreTextFilter }}
          </div>
          <div class="mt-4 flex justify-space-between">
            <div :class="getPlannedDateStyle(task)">
            <span>
              План: {{ task.plannedDate | dateTimeFilter }}
            </span>
            </div>
          </div>
          <div class="flex justify-space-between">
            <div :class="getPlannedDateStyle(task)">
            <span>
              Поставлена: {{ task.responsibleDate | dateTimeFilter }}
            </span>
            </div>
          </div>
          <div class="flex justify-space-between text-gray-400">
            Взята в работу (план/факт):
            {{ task.plannedStartDate | dateTimeFilter }} /
            {{ task.startDate | dateTimeFilter }}
          </div>
          <div class="flex justify-space-between" :class="getPlannedDateStyle(task)">
            Выполнена (план/факт):
            {{ task.plannedFinishDate | dateTimeFilter }} /
            {{ task.finishDate | dateTimeFilter }}
          </div>
          <div class="flex justify-space-between">
            <div class="text-gray-400">
            <span>
              Исполнитель: {{ task.responsibleUser.fio }}
            </span>
            </div>
            <div>
              <div v-if="task.isOverdue" class="text-danger flex items-center">
                <i class="pi pi-exclamation-triangle mr-2" /> просрочена по таймеру
              </div>
              <div v-else-if="task.isLittle" class="text-warning flex items-center">
                <i class="pi pi-bolt mr-2" /> остается мало времени на исполнение
              </div>
              <div v-if="!task.isClosed24" class="text-danger flex items-center">
                <i class="pi pi-clock mr-2" /> не закрыта за 24 часа
              </div>
            </div>
          </div>
        </router-link>
      </div>
      <div class="flex flex-col sm:flex-row justify-space-between">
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
    </div>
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
import {getIntegerStorage} from "@app/util/helper";
import TaskFilter from "@app/modules/CRM/Tasks/Pages/_components/TaskFilter.vue";
import _ from "lodash";
import TableManagement from "@app/components/_ui/TableManagement/TableManagement.vue";
import ApiUserService from "@/js/api/UserService";

export default {
  name: "List",
  components: {TableManagement, TaskFilter, TaskStatusBadge, YoNumberItemsPerPage, YoPagination},
  filters: {
    priceFilter,
    dateTimeFilter,
    moreTextFilter,
  },
  data() {
    return {
      smartFilter: {},
      taskFilter: {},
      assignableUsers: [],
      curatorsUsers: [],
      columns: [
        {label: 'Текст задачи', value: 'message', map: task => task.message},
        {label: 'Автор', value: 'author', map: task => task.author.fio},
        {label: 'Компания', value: 'companyTitle', map: task => task.companyTitle},
        {label: 'Сделка', value: 'dealTitle', map: task => task.dealTitle},
      ],
      availableColumns: {
        message: {label: 'Текст задачи', value: 'message', map: task => task.message},
        author: {label: 'Автор', value: 'author', map: task => task.author.fio},
        companyTitle: {label: 'Компания', value: 'companyTitle', map: task => task.companyTitle},
        dealTitle: {label: 'Сделка', value: 'dealTitle', map: task => task.dealTitle},
        createdDate: {
          label: 'Дата создания',
          value: 'createdDate',
          map: task => moment(task.createdDate).format('DD.MM.YYYY H:m:s')
        },
      },
      debounced: _.debounce(this.loadTasks, 500, {trailing: true}),
      TaskStatus,
    }
  },
  computed: {
    ...mapGetters({
      tasks: 'tasks/tasks',
      pagination: 'tasks/pagination',
      isTaskNonViewed: 'common/isTaskNonViewed',
      typesForSelect: 'tasks/typesForSelect',
      isTaskListLoading: 'tasks/isTaskListLoading',
    }),
    isEmpty() {
      return this.tasks.length === 0;
    },
    query() {
      return this.$route.query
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
    },
  },
  async mounted() {
    await this.loadUsers()
    this.filterSetByQuery();
    this.fillItemsPerPage(getIntegerStorage('crm.tasks.perPage', this.pagination.itemsPerPage))
    this.fillPage(getIntegerStorage('crm.tasks.page', this.pagination.page))
    await this.debounced();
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
    async loadUsers() {
      this.assignableUsers = (await ApiUserService.getAssignableUsers()).map(state => {
        return {label: state.fio, value: state.id};
      });
      this.curatorsUsers = (await ApiUserService.getCuratorUsers()).map(state => {
        return {label: state.fio, value: state.id};
      });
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
      if (JSON.stringify({...value}) === JSON.stringify(this.smartFilter)) {
        return;
      }
      this.smartFilter = { ...value };
      this.fillFilter({...this.taskFilter, ...value})
      this.debounced();
    },
    taskFilterChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.taskFilter)) {
        return;
      }
      this.taskFilter = { ...value };
      this.fillFilter({...this.smartFilter, ...value})
      this.debounced();
    },
    clearFilter() {
      this.$refs.taskFilter.clearFilter()
      this.$refs.taskTableManagement.clearFilter()
    },
    filterSetByQuery() {
      if (Object.values(this.query).length === 0) return false;
      const hasQueryFilter = this.$refs.taskTableManagement.queryFilter(this.query)
      if (hasQueryFilter) {
        this.$refs.taskFilter.clearFilter()
      }
      if (!!this.query.search) {
        this.$refs.taskFilter.searchSet(this.query.search)
      }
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
      localStorage.setItem('crm.tasks.page', this.pagination.page)
    },
    perPageChange(value) {
      this.fillPage(1)
      this.fillItemsPerPage(value)
      this.loadTasks()
      localStorage.setItem('crm.tasks.perPage', value);
      localStorage.setItem('crm.tasks.page', this.pagination.page);
    },
  },
  watch: {
    // 'query.search': function () {
    //   if ("")
    //   this.searchFilter = this.query.search ?? null;
    //   this.loadTasksDebounced()
    // }
  },
}
</script>

<style lang="scss" scoped>
.task {
  a {
    color: rgb(var(--color-black));

    &:hover {
      text-decoration: underline;
    }
  }
}
</style>
