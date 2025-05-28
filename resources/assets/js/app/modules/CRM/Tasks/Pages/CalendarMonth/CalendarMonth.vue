<template>
  <div class="mt-4">
    <smart-filter
      ref="smartFilter"
      :disabled="isTaskListLoading"
      :list="filterList"
      class="mt-4"
      name="crm.tasks"
      @change="filterChange"
    />
    <!-- Быстрый фильтр -->
    <task-filter @change="taskFilterChange" ref="taskFilter" :disabled="isTaskListLoading"/>
    <div class="text-center section task-calendar">
      <div class="text-right mb-2 text-gray-400">
        Найдено задач: {{ pagination.total }}
      </div>
      <v-calendar
        :attributes="attributes"
        :masks="masks"
        class="custom-calendar max-w-full"
        disable-page-swipe
        is-expanded
        @update:to-page="updateToPage"
      >
        <template v-slot:day-content="{ day, attributes }">
          <div class="flex flex-col z-10">
            <span class="day-label text-sm text-gray-900">{{ day.day }}</span>
            <div class="flex-grow ">
              <p
                v-for="attr in sortDayEvents(attributes)"
                :key="attr.key"
                :class="getBlockClass(attr.customData.status)"
                class="text-xs mb-1 task-block"
                @click="open(attr.key)"
              >
                {{ attr.customData.dateTime | hourMinute }}: {{ attr.customData.title }}
              </p>
            </div>
          </div>
        </template>
      </v-calendar>
    </div>
  </div>
</template>

<script>
import {endOfMonth, format, startOfMonth} from "date-fns"
import {mapActions, mapGetters, mapMutations} from "vuex"
import _ from 'lodash'
import {moreTextFilter} from "@/js/api/filters/filters";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import TaskFilter from "@app/modules/CRM/Tasks/Pages/_components/TaskFilter.vue";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import {integerStorage} from "@/js/api/utils/storage";
import ApiUserService from "@/js/api/UserService";

export default {
  name: 'CalendarMonth',
  components: {TaskFilter, SmartFilter},
  filters: {
    hourMinute(value) {
      return format(new Date(value), 'HH:mm')
    },
  },
  computed: {
    ...mapGetters({
      tasks: 'tasks/tasks',
      filter: 'tasks/filter',
      pagination: 'tasks/pagination',
      typesForSelect: 'tasks/typesForSelect',
      isTaskListLoading: 'tasks/isTaskListLoading',
    }),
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
        hasError: {
          label: 'С ошибками',
          value: 'hasError',
          type: 'checkbox',
        },
      }
    },
    attributes() {
      return this.tasks.map(task => {
        return {
          key: task.id,
          customData: {title: moreTextFilter(task.message, 50), dateTime: task.plannedDate, status: task.status},
          dates: new Date(task.plannedDate)
        }
      })
    },
  },
  async mounted() {
    await this.loadUsers()
    this.autoLoad = true;
    await this.debounced();
    setInterval(this.silentDebounced, 60000)
  },
  destroyed() {
    this.autoLoad = false;
  },
  data() {
    return {
      masks: {
        smartFilter: {},
        taskFilter: {},
        assignableUsers: [],
        curatorsUsers: [],
        weekdays: 'WWW',
      },
      debounced: _.debounce(() => {
        if (!this.autoLoad) return
        this.loadTasks()
      }, 500, {trailing: true}),
      silentDebounced: _.debounce(() => {
        if (!this.autoLoad) return
        this.loadTasks(true)
      }, 500, {trailing: true}),
    };
  },
  methods: {
    ...mapMutations({
      fillFilter: 'tasks/fillFilter',
    }),
    ...mapActions({
      loadTasks: 'tasks/loadTasks',
    }),
    async loadUsers() {
      this.assignableUsers = (await ApiUserService.getEmployees()).map(state => {
        return {label: state.fio, value: state.id};
      });
      this.curatorsUsers = (await ApiUserService.getCuratorUsers()).map(state => {
        return {label: state.fio, value: state.id};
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
    open(taskId) {
      this.$router.push({name: 'task', params: {id: taskId}})
    },
    getBlockClass(status) {
      if (status === TaskStatus.FINISHED.id) {
        return `task-badge__${status} through`
      }
      return `task-badge__${status}`
    },
    sortDayEvents(attributes) {
      return _.sortBy(attributes, attribute => attribute.customData.dateTime)
    },
    updateToPage({month, year}) {
      const filter = {
        ...this.filter,
        ...{
          plannedDate: {
            from: format(startOfMonth(new Date(year, month - 1)), 'yyyy-MM-dd'),
            to: format(endOfMonth(new Date(year, month - 1)), 'yyyy-MM-dd'),
          }
        }
      }
      this.fillFilter(filter)
      this.loadTasks()
    }
  }
};
</script>
<style>
@import "@/js/app/styles/tasks.scss";
</style>

<style lang="scss" scoped>
::-webkit-scrollbar {
  width: 0;
}

::-webkit-scrollbar-track {
  display: none;
}

::v-deep(.custom-calendar.vc-container) {
  --day-border: 1px solid #b8c2cc;
  --day-border-highlight: 1px solid #b8c2cc;
  --day-width: 90px;
  --day-height: 150px;
  --weekday-bg: #f8fafc;
  --weekday-border: 1px solid #eaeaea;

  border-radius: 0;
  width: 100%;

  & .vc-header {
    background-color: #f1f5f8;
    padding: 10px 0;
  }

  & .vc-weeks {
    padding: 0;
  }

  & .vc-weekday {
    background-color: var(--weekday-bg);
    border-bottom: var(--weekday-border);
    border-top: var(--weekday-border);
    padding: 5px 0;
  }

  .vc-day {
    padding: 0 5px 3px 5px;
    text-align: left;
    min-height: var(--day-height);
    min-width: var(--day-width);
    background-color: white;

    &.weekday-1,
    &.weekday-7 {
      background-color: #eff8ff;
    }

    &:not(.on-bottom) {
      border-bottom: var(--day-border);

      &.weekday-1 {
        border-bottom: var(--day-border-highlight);
      }
    }

    &:not(.on-right) {
      border-right: var(--day-border);
    }
  }

  & .vc-day-dots {
    margin-bottom: 5px;
  }

  .task-block {
    border-radius: .3em;
    padding: .5em;
    cursor: pointer;
  }
}
</style>
