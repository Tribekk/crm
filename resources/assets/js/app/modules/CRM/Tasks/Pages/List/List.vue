<template>
  <div class="overflow-x-auto -mx-2 p-3 pt-4 task-list">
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

export default {
  name: "List",
  components: {TaskStatusBadge, YoNumberItemsPerPage, YoPagination},
  filters: {
    priceFilter,
    dateTimeFilter,
    moreTextFilter,
  },
  computed: {
    ...mapGetters({
      tasks: 'tasks/tasks',
      pagination: 'tasks/pagination',
      isTaskNonViewed: 'common/isTaskNonViewed',
    }),
  },
  data() {
    return {
      TaskStatus,
    }
  },
  mounted() {
    this.fillItemsPerPage(getIntegerStorage('crm.tasks.perPage', this.pagination.itemsPerPage))
    this.fillPage(getIntegerStorage('crm.tasks.page', this.pagination.page))
    this.loadTasks()
  },
  methods: {
    ...mapMutations({
      fillItemsPerPage: 'tasks/fillItemsPerPage',
      fillPage: 'tasks/fillPage',
    }),
    ...mapActions({
      loadTasks: 'tasks/loadTasks',
    }),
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
  }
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
