<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'tasks'}">Задачи</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>

    <div class="content-wrapper">
      <div class="content-head">
        <h2 class="content-head_title">
          Список задач
        </h2>
      </div>

      <div
        class="filter-block"
      >
        <div class="box p-5 px-3 intro-y">
          <filters
            @reset="resetFilter"
            :filter="currentFilter"
          />
        </div>
      </div>

      <div class="overflow-x-auto -mx-2 px-3">
        <table class="table table-report max-md:table-adaptive table-tasks">
          <thead>
          <tr>
            <th
              @click="sortByKey('id')"
              class="pr-0"
            >
              <div class="flex items-center nowrap">
                ID
                <svg-sort
                  :class="{_sort_not_active : sort.order_by !== 'id'}"
                  :sort="getSortDirection('id')"
                />
              </div>
            </th>
            <th>
              Название
            </th>
            <th
              @click="sortByKey('responsible_fio')"
            >
              <div class="flex items-center nowrap">
                Менеджер
                <svg-sort
                  :class="{_sort_not_active : sort.order_by !== 'responsible_fio'}"
                  :sort="getSortDirection('responsible_fio')"
                />
              </div>
            </th>
            <th
              @click="sortByKey('date_planned')"
            >
              <div class="flex items-center nowrap">
                Крайний срок
                <svg-sort
                  :class="{_sort_not_active : sort.order_by !== 'date_planned'}"
                  :sort="getSortDirection('date_planned')"
                />
              </div>
            </th>
            <th
              @click="sortByKey('status')"
            >
              <div class="flex items-center nowrap">
                Статус
                <svg-sort
                  :class="{_sort_not_active : sort.order_by !== 'status'}"
                  :sort="getSortDirection('status')"
                />
              </div>
            </th>
            <th>
              Заявка
            </th>
            <th>
              Клиент
            </th>
            <th>
              Агент
            </th>

          </tr>
          </thead>
          <tbody v-if="!loading && hasTasks">
          <tr
            v-for="task in taskList"
            :key="task.id"
          >
            <td>
              {{ task.id }}
            </td>
            <td>
              <router-link :to="{name:'selling-task-show', params:{id:task.id}}">
                {{ task.title }}
              </router-link>

            </td>
            <td>
              {{ task.responsible_fio }}
            </td>
            <td>
              {{ task.date_planned }}
            </td>
            <td>
              <span
                :class="{'task-open':task.status === SellingTaskStatusEnum.OPENED.id,'task-finished':task.status === SellingTaskStatusEnum.FINISHED.id}"
              >
                {{ SellingTaskStatusEnum.from(task.status).getTitle() }}
              </span>
            </td>
            <td>
              <template v-if="task.bid">
                <a :href="`/bids/new/${task.bid.id}`" target="_blank">
                  {{ task.bid.number_request }}
                </a>
                <div>
                  {{ task.bid.exec_sum | priceFilter }}
                </div>
              </template>
            </td>

            <td>
              <template v-if="task.client">
                <div>{{ task.client.short_name }}</div>
                <div>ИНН {{ task.client.inn }}</div>
              </template>
            </td>
            <td>
              <template v-if="task.agent">
                <a :href="`/agents/${task.agent.id}`" target="_blank">
                  {{ task.agent.fio }}
                </a>
              </template>
            </td>
          </tr>
          </tbody>
        </table>
        <line-loader v-if="loading"/>
        <yo-table-result-not-found
          v-if="!loading && !hasTasks"
        />
        <yo-pagination
          v-if="totalPagesAmount > 1"
          v-model="pagination.currentPage"
          :page-count="totalPagesAmount"
        />
      </div>
    </div>

  </div>
</template>

<script>
import SvgSort from "@app/components/svg/SvgSort.vue";
import ApiSellingTasksService from "@/js/api/SellingTasksService";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import { SellingTaskStatusEnum } from "@/js/api/Enums/EnumList";
import { priceFilter } from "@app/util/filters";
import Filters from "@app/modules/Base/SellingTask/SellingTaskListPage/Filters";
import _ from 'lodash';

export default {
  name: "SellingTaskListPage",
  components: {Filters, LineLoader, YoPagination, YoTableResultNotFound, SvgSort},
  filters: {
    priceFilter,
  },
  computed: {

    hasTasks() {
      return this.taskList.length > 0;
    },

    totalPagesAmount() {
      return Math.ceil(this.pagination.totalRecords / this.pagination.recordsPerPage);
    },

  },
  data() {
    return {
      SellingTaskStatusEnum,
      loading: false,
      sort: {
        order_by: 'id',
        direction: 'desc',
      },
      initialFilter: {
        id: null,
        status: [],
        number_request: null,
        agent: null,
        client: null,
      },
      currentFilter: {},
      taskList: [],
      pagination: {
        currentPage: 1,
        recordsPerPage: 10,
        totalRecords: 0,
      },
      loadTasksWithDebounce: null,
      // Нужен ли делей для последующего запроса задач
      delay: true,
    }
  },
  created() {
    this.resetFilter();
    this.loadTasksWithDebounce = _.debounce(this.loadTaskList, 500, {trailing: true});
  },
  methods: {

    getSortDirection(key) {
      if (this.sort.order_by === key) {
        return this.sort.direction;
      }
      return 'desc';
    },

    loadTaskList() {
      this.loading = true;
      const queryData = {
        page: this.pagination.currentPage,
        itemsPerPage: this.pagination.recordsPerPage,
        sort: this.sort,
        filter: {
          ...this.currentFilter,
          page: this.pagination.currentPage,
          itemsPerPage: this.pagination.recordsPerPage,
        },
      }
      this.taskList = [];
      this.pagination.totalRecords = 0;
      return ApiSellingTasksService.getTaskList(queryData)
        .then(data => {
          this.taskList = data.items;
          this.pagination.totalRecords = data.total;
        })
        .finally(() => this.loading = false);
    },

    sortByKey(key) {
      if (this.sort.order_by === key) {
        this.sort.direction = this.sort.direction === 'asc' ? 'desc' : 'asc';
      } else {
        this.sort.order_by = key;
        this.sort.direction = 'desc';
      }
      this.loadTaskList();
    },

    resetFilter() {
      if (JSON.stringify(this.currentFilter) === JSON.stringify(this.initialFilter)) {
        return;
      }
      this.delay = false;
      this.currentFilter = _.clone(this.initialFilter);
    },

  },
  watch: {
    'pagination.currentPage'() {
      this.loadTaskList();
    },
    currentFilter: {
      deep: true,
      handler() {
        if (this.delay) {
          return this.loadTasksWithDebounce();
        }
        try {
          this.loadTaskList();
        } catch (e) {
          console.error(e);
        }
        this.delay = true;
      }
    }
  }
}
</script>
<style lang="scss" scoped>
.table-tasks {
  td {
    a {
      text-decoration: underline;
      color: rgb(var(--color-black));
    }

    .change-status-btn {
      min-width: 95px;
    }
  }
}

.task-finished, .task-open {
  padding: 5px 10px;
  border-radius: 30px;
}

.task-finished {
  background-color: rgb(var(--color-green-500));
  color: white;
}

.task-open {
  color: rgb(var(--color-gray-700));
  background-color: rgb(var(--color-gray-200));
}

.dark .task-open {
  background-color: rgb(var(--color-gray-700));
}
</style>
