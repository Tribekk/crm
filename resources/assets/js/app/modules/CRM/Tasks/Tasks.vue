<template>
  <div class="content">
    <smart-filter
      :list="filterList"
      :disabled="loading"
      name="crm.tasks"
      @change="filterChange"
    />
    <div class="overflow-x-auto -mx-2 px-3 mt-6">
      <template v-if="!loading">
        <div>
          <div
            v-for="(task) in tasks"
            :key="task.id"
            class="box p-5 mb-6 relative"
          >
            <div class="flex justify-space-between items-center">
              <div class="text-lg text-inherit flex">
                <div class="badge badge-info mr-2">
                  {{ task.type.title }}
                </div>
                {{ task.title }}
              </div>
              <div class="flex">
                <div class="badge badge-info" :class="getStateStyle(task)">
                  {{ getStateTitle(task) }}
                </div>
              </div>
            </div>
            <div class="mt-4 flex justify-space-between">
              <div :class="getPlannedDateStyle(task)">
                <span>
                  План: {{ task.plannedDate | dateTimeFilter }}
                </span>
              </div>
              <div :class="getPlannedDateStyle(task)">
                {{ getPlannedDateDuration(task) }}
              </div>
            </div>
            <div class="flex justify-space-between">
              <div v-if="task.status === 'FINISHED'" :class="getPlannedDateStyle(task)">
                <span>
                  Выполнена: {{ '2024-08-23 10:00:00' | dateTimeFilter }}
                </span>
              </div>
              <div :class="getPlannedDateStyle(task)">
                {{ getFinishDateDuration(task) }}
              </div>
            </div>
            <div class="mt-4 flex justify-space-between">
              <div class="text-gray-400">
                <span>
                  Исполнитель: {{ task.responsibleUser.fio }}
                </span>
              </div>
            </div>
          </div>
        </div>
        <div class="flex flex-col sm:flex-row justify-space-between">
          <yo-pagination
            @input="pageChange"
            v-model="page"
            :pageCount="pagination.lastPage"
            class="intro-y"
          />
          <yo-number-items-per-page
            @input="perPageChange"
            v-model="itemsPerPage"
          />
        </div>
      </template>
      <line-loader v-else/>
    </div>
  </div>
</template>
<script>
import {priceFilter, dateTimeFilter} from "@app/util/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import TaskService from "@/js/api/CRM/TaskService";
import ApiTaskTypeService from "@/js/api/Directories/TaskTypeService";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import moment from "moment";

export default {
  name: "Tasks",
  components: {YoNumberItemsPerPage, YoPagination, SmartFilter, LineLoader},
  filters: {
    priceFilter,
    dateTimeFilter
  },
  data() {
    return {
      statuses: [],
      tasks: [],
      loading: false,
      filter: [],
      states: [],
      filterList: {
        status: {
          label: 'Статус',
          value: 'status',
          type: 'select',
          options: [],
        },
        type: {
          label: 'Тип задачи',
          value: 'type',
          type: 'select',
          options: [],
        },
        text: {
          label: 'Текст задачи',
          value: 'text'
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
        responsibleFio: {
          label: 'Исполнитель',
          value: 'responsibleFio'
        },
        authorFio: {
          label: 'Автор',
          value: 'authorFio'
        },
      },
      page: 1,
      itemsPerPage: 10,
      defaultItemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
    }
  },
  async mounted() {
    this.page = localStorage.getItem('crm.tasks.page') ? parseInt(localStorage.getItem('crm.tasks.page'), 10) : this.page;
    this.perPage = parseInt(localStorage.getItem('crm.tasks.perPage') ?? this.perPage, 10);
    await this.loadTaskTypes();
    await this.loadTaskStatuses();
    await this.loadTasks();
  },
  methods: {
    async loadTaskTypes() {
      return await ApiTaskTypeService.getTaskTypes().then((list) => {
        this.filterList.type.options = list.map(type => {
          return {
            label: type.title,
            value: type.id
          };
        });
      });
    },
    async loadTaskStatuses() {
      await TaskService.getTaskStatuses().then((response) => {
        this.statuses = response;
        this.filterList.status.options = this.statuses.map(status => {
          return {
            label: status.title,
            value: status.id
          };
        });
      });
    },
    async loadTasks() {
      this.loading = true;
      await TaskService.getTasks(this.filter, this.page, this.itemsPerPage).then((response) => {
        this.tasks = response.items;
        this.pagination = {
          total: response.total,
          lastPage: response.lastPage
        };
      });
      this.loading = false;
    },
    getStateTitle(task) {
      const status = this.statuses.find(s => s.id === task.status);
      return !!status ? status.title : task.status;
    },
    getStateStyle(task) {
      return 'task-badge__' + task.status;
    },
    pageChange(value) {
      this.loadTasks();
      localStorage.setItem('crm.tasks.page', value);
    },
    perPageChange(value) {
      this.page = 1;
      this.loadTasks();
      localStorage.setItem('crm.tasks.perPage', value);
      localStorage.setItem('crm.tasks.page', this.page);
    },
    filterChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return;
      }
      this.filter = {...value};
      this.loadTasks();
    },
    getPlannedDateDuration(task) {
      if (task.status === 'FINISHED') {
        return '';
      }
      if (moment.now() >= moment(task.plannedDate)) {
        const duration = moment.duration(moment(new Date()).diff(moment(task.plannedDate)));
        return 'Просрочена: '
          + (duration.days() === 0 ? '' : (duration.days() + ' д. '))
          + (duration.hours() + ' ч. ')
          + (duration.minutes() + ' м. ');
      }
      const duration = moment.duration(moment(task.plannedDate).diff(moment(new Date())));
      return 'Осталось: '
        + (duration.days() === 0 ? '' : (duration.days() + ' д. '))
        + (duration.hours() + ' ч. ')
        + (duration.minutes() + ' м. ');
    },
    getFinishDateDuration(task) {
      if (task.status !== 'FINISHED') {
        return '';
      }
      const finish = '2024-08-23 12:12:00';
      const duration = moment.duration(moment(finish).diff(moment(task.createdDate)));
      return 'Выполнена за: '
        + (duration.days() === 0 ? '' : (duration.days() + ' д. '))
        + (duration.hours() === 0 ? '' : (duration.hours() + ' ч. '))
        + (duration.minutes() + ' м. ');
    },
    getPlannedDateStyle(task) {
      if (task.status === 'FINISHED') {
        const finish = '2024-08-23 10:00:00';
        if (moment(finish) >= moment(task.plannedDate)) {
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
  },
}
</script>

<style scoped lang="scss">
.task-badge {
  &__NEW {
    background: #00b2ff;
  }

  &__EXECUTING {
    background: #ffd91b;
  }

  &__PAUSED {
    background: #f5dcd8;
  }

  &__RETURNED {
    background: #f0b0b0;
  }

  &__FINISHED {
    background: #71a863;
  }

  &__type {
    background: #bfbfbf;
  }
}
</style>
