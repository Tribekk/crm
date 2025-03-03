<template>
  <div class="content">
    <smart-filter
      ref="smartFilter"
      :disabled="isTaskListLoading"
      :list="filterList"
      class="mt-4"
      name="crm.tasks"
      @change="filterChange"
    />

    <!-- Быстрый фильтр -->
    <div class="row form-group items-top my-4">
      <div class="col-12 col-md-7">
        <div class="flex justify-space-between items-center">
          <input
            v-model="searchFilter"
            :disabled="isTaskListLoading"
            autocomplete="off"
            class="form-control w-full box _md_small mr-2"
            placeholder="Быстрый поиск по тексту или заголовку задачи"
            type="text"
            @input="searchFilterChange"
          >
          <yo-button
            :disabled="isTaskListLoading || !searchFilter"
            class="btn btn-sm mr-4"
            label="Очистить"
            @click="searchFilterClear"
          />
        </div>
        <div class="flex items-center mt-2">
          <div class="btn-group w-auto mr-4">
            <yo-button
              :class="{'btn-primary': isActiveFilter}"
              :disabled="isTaskListLoading"
              class="btn btn-sm"
              label="Активные"
              @click="isActiveFilterChange"
            />
            <yo-button
              :class="{'btn-primary': isClosedFilter}"
              :disabled="isTaskListLoading"
              class="btn btn-sm"
              label="Закрытые"
              @click="isClosedFilterChange"
            />
          </div>
          <div v-if="!$store.getters['user/hasPermission']('task.accessOnlyMy')" class="btn-group w-auto mr-4">
            <yo-button
              :class="{'btn-primary': iAmResponsibleFilter}"
              :disabled="isTaskListLoading"
              class="btn btn-sm"
              label="Я исполнитель"
              @click="iAmResponsibleFilterChange"
            />
            <yo-button
              :class="{'btn-primary': iAmAuthorFilter}"
              :disabled="isTaskListLoading"
              class="btn btn-sm"
              label="Я автор"
              @click="iAmAuthorFilterChange"
            />
          </div>
        </div>
      </div>
      <div class="col-12 col-md-5">
        <div class="flex justify-end items-center">
          <date-range
            v-model="createdAtFilter"
            :disabled="isTaskListLoading"
            position-from="right"
            position-to="right"
            format="DD.MM.YYYY"
            placeholder="дд.мм.гггг"
            @input="createdAtFilterChange"
          />
        </div>
      </div>
    </div>

    <div class="flex justify-space-between mt-2">
      <div class="flex gap-2">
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
        v-if="$store.getters['user/hasPermission']('task.write')"
        label="Добавить задачу"
        @click="showAddTaskModal"
      />
    </div>

    <div v-if="isEmpty" class="alert alert-secondary mt-4">
      Не найдено ни одной задачи для заданных параметров фильтрации. Вы можете
      <yo-button
        class="btn btn-sm mx-2"
        label="очистить фильтр"
        @click="filterClear"
      />
    </div>
    <div v-else class="mt-4">
      <list v-if="isListView"/>
      <calendar-month v-if="isMonthCalendarView"/>
    </div>

    <new-task ref="createTaskModal"/>
  </div>
</template>
<script>
import {dateTimeFilter, priceFilter} from "@/js/api/filters/filters";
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
import ApiUserService from "@/js/api/UserService";
import DateRange from "@app/components/_ui/DateRange.vue";

export default {
  name: "Tasks",
  components: {
    DateRange,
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
    }),
    isEmpty() {
      return this.tasks.length === 0;
    },
    query() {
      return this.$route.query
    },
    filterList() {
      let list = {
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
      loadTasksDebounced: _.debounce(this.loadTasks, 500, {trailing: true}),
      assignableUsers: [],
      curatorsUsers: [],
      searchFilter: null,
      iAmResponsibleFilter: false,
      iAmAuthorFilter: false,
      isActiveFilter: false,
      isClosedFilter: false,
      createdAtFilter: {
        from: null,
        to: null,
      },
    }
  },
  async mounted() {
    this.fillViewType(this.query.viewType ?? 'list')
    await this.loadUsers()
    this.filterSetByQuery()
    await this.loadTypes()
    this.searchFilter = this.query.search ?? null;
    // if (localStorage.getItem('crm.tasks.searchFilter')) {
    //   this.searchFilter = localStorage.getItem('crm.tasks.searchFilter');
    //   this.fillFilter({...this.filter, search: this.searchFilter })
    // }
    if (localStorage.getItem('crm.tasks.iAmResponsibleFilter')) {
      this.iAmResponsibleFilter = localStorage.getItem('crm.tasks.iAmResponsibleFilter') === 'true';
      this.fillFilter({...this.filter, iAmResponsible: this.iAmResponsibleFilter })
    }
    if (localStorage.getItem('crm.tasks.iAmAuthorFilter')) {
      this.iAmAuthorFilter = localStorage.getItem('crm.tasks.iAmAuthorFilter') === 'true';
      this.fillFilter({...this.filter, iAmAuthor: this.iAmAuthorFilter })
    }
    if (
      localStorage.getItem('crm.tasks.isActiveFilter')
      && localStorage.getItem('crm.tasks.isActiveFilter') === 'true'
    ) {
      this.isActiveFilter = localStorage.getItem('crm.tasks.isActiveFilter') === 'true';
      this.fillFilter({...this.filter, isActive: this.isActiveFilter, isClosed: false })
    } else if (
      localStorage.getItem('crm.tasks.isClosedFilter')
      && localStorage.getItem('crm.tasks.isClosedFilter') === 'true'
    ) {
      this.isClosedFilter = localStorage.getItem('crm.tasks.isClosedFilter') === 'true';
      this.fillFilter({...this.filter, isClosed: this.isClosedFilter, isActive: false })
    }
    if (localStorage.getItem('crm.tasks.createdAtFilter')) {
      this.createdAtFilter = JSON.parse(localStorage.getItem('crm.tasks.createdAtFilter'));
      this.fillFilter({...this.filter, createdAt: this.createdAtFilter })
    }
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
      fillViewType: 'tasks/fillViewType',
    }),
    ...mapActions({
      loadTasks: 'tasks/loadTasks',
      loadTypes: 'tasks/loadTypes',
    }),
    filterSetByQuery() {
      if (Object.values(this.query).length === 0) return
      this.createdAtFilter = {
        from: this.query.from ?? this.createdAtFilter.from,
        to: this.query.to ?? this.createdAtFilter.to,
      }
      // this.fillFilter({...this.filter, createdAt: this.createdAtFilter })
      this.$refs.smartFilter.queryFilter(this.query);
    },
    async loadUsers() {
      this.assignableUsers = (await ApiUserService.getAssignableUsers()).map(state => {
        return {label: state.fio, value: state.id};
      });
      this.curatorsUsers = (await ApiUserService.getCuratorUsers()).map(state => {
        return {label: state.fio, value: state.id};
      });
    },
    filterChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return;
      }
      this.fillFilter({...value})
      this.loadTasksDebounced();
    },
    searchFilterChange() {
      localStorage.setItem('crm.tasks.searchFilter', this.searchFilter);
      this.fillFilter({...this.filter, search: this.searchFilter })
      this.loadTasksDebounced();
    },
    searchFilterClear() {
      this.searchFilter = null;
      localStorage.removeItem('crm.tasks.searchFilter');
      this.$router.push({name: 'tasks'})
      this.fillFilter({...this.filter, search: null })
      this.loadTasksDebounced();
    },
    iAmResponsibleFilterChange() {
      this.iAmResponsibleFilter = !this.iAmResponsibleFilter;
      localStorage.setItem('crm.tasks.iAmResponsibleFilter', this.iAmResponsibleFilter);
      this.fillFilter({...this.filter, iAmResponsible: this.iAmResponsibleFilter })
      this.loadTasksDebounced();
    },
    iAmAuthorFilterChange() {
      this.iAmAuthorFilter = !this.iAmAuthorFilter;
      localStorage.setItem('crm.tasks.iAmAuthorFilter', this.iAmAuthorFilter);
      this.fillFilter({...this.filter, iAmAuthor: this.iAmAuthorFilter })
      this.loadTasksDebounced();
    },
    isActiveFilterChange() {
      this.isActiveFilter = !this.isActiveFilter;
      if (this.isActiveFilter) {
        this.isClosedFilter = false;
      }
      localStorage.setItem('crm.tasks.isActiveFilter', this.isActiveFilter);
      this.fillFilter({...this.filter, isActive: this.isActiveFilter, isClosed: this.isClosedFilter })
      this.loadTasksDebounced();
    },
    isClosedFilterChange() {
      this.isClosedFilter = !this.isClosedFilter;
      if (this.isClosedFilter) {
        this.isActiveFilter = false;
      }
      localStorage.setItem('crm.tasks.isClosedFilter', this.isClosedFilter);
      this.fillFilter({...this.filter, isActive: this.isActiveFilter, isClosed: this.isClosedFilter })
      this.loadTasksDebounced();
    },
    createdAtFilterChange(value) {
      localStorage.setItem('crm.tasks.createdAtFilter', JSON.stringify(value));
      this.fillFilter({...this.filter, createdAt: this.createdAtFilter })
      this.loadTasksDebounced();
    },
    filterClear() {
      this.searchFilter = null;
      this.iAmResponsibleFilter = false;
      this.iAmAuthorFilter = false;
      this.isActiveFilter = false;
      this.isClosedFilter = false;
      this.createdAtFilter = {
        from: null,
        to: null,
      };
      localStorage.removeItem('crm.tasks.searchFilter');
      localStorage.removeItem('crm.tasks.iAmResponsibleFilter');
      localStorage.removeItem('crm.tasks.iAmAuthorFilter');
      localStorage.removeItem('crm.tasks.createdAtFilter');
      localStorage.removeItem('crm.tasks.isActiveFilter');
      localStorage.removeItem('crm.tasks.isClosedFilter');
      this.fillFilter({})
      this.loadTasksDebounced();
    },
    showAddTaskModal() {
      this.$refs.createTaskModal.show()
    },
    changeViewType(type) {
      this.$router.push({name: 'tasks', query: {...this.$route.query, ...{viewType: type}}})
      this.fillViewType(type)
      this.$refs.smartFilter.clearFilter()
      this.loadTasksDebounced()
    },
  },
  watch: {
    'query.search': function () {
      this.searchFilter = this.query.search ?? null;
      this.loadTasksDebounced()
    }
  },
}
</script>
