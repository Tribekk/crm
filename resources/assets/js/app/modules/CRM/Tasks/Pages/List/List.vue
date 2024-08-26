<template>
  <div class="overflow-x-auto -mx-2 px-3 task-list">
    <div>
      <div
        v-for="(task) in tasks"
        :key="task.id"
        class="box p-5 mb-6 relative task"
      >
        <div class="flex justify-space-between items-center">
          <div class="text-lg text-inherit flex">
            <div class="badge badge-info mr-2">
              {{ task.type.title }}
            </div>
            <router-link :to="{name: 'task', params: {id: task.id}}">
              {{ task.message }}
            </router-link>
          </div>
          <div class="flex">
            <div class="badge badge-info" :class="getStateStyle(task)">
              {{ TaskStatus.from(task.status).getTitle() }}
            </div>
            <div
              v-if="isTaskNonViewed(task.id)"
              class="badge badge-info"
            >
              Не просмотрено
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
          <div
            v-if="task.status === TaskStatus.FINISHED.id"
            :class="getPlannedDateStyle(task)"
          >
            <span>
              Выполнена: {{ task.finishDate | dateTimeFilter }}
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
        v-model="pagination.page"
        @input="pageChange"
        :pageCount="pagination.lastPage"
        class="intro-y"
      />
      <yo-number-items-per-page
        @input="perPageChange"
        v-model="pagination.itemsPerPage"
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
import {dateTimeFilter, priceFilter} from "@app/util/filters";

export default {
  name: "List",
  components: {YoNumberItemsPerPage, YoPagination},
  filters: {
    priceFilter,
    dateTimeFilter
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
  methods: {
    ...mapMutations({
      fillItemsPerPage: 'tasks/fillItemsPerPage',
      fillPage: 'tasks/fillPage',
    }),
    ...mapActions({
      loadTasks: 'tasks/loadTasks',
    }),
    getStateStyle(task) {
      return 'task-badge__' + task.status;
    },
    getPlannedDateStyle(task) {
      if (task.status === TaskStatus.FINISHED.id) {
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
    getPlannedDateDuration(task) {
      if (task.status === TaskStatus.FINISHED.id) {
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
      if (task.status !== TaskStatus.FINISHED.id) {
        return '';
      }
      const finish = '2024-08-23 12:12:00';
      const duration = moment.duration(moment(finish).diff(moment(task.createdDate)));
      return 'Выполнена за: '
        + (duration.days() === 0 ? '' : (duration.days() + ' д. '))
        + (duration.hours() === 0 ? '' : (duration.hours() + ' ч. '))
        + (duration.minutes() + ' м. ');
    },
    pageChange() {
      this.loadTasks()
    },
    perPageChange(value) {
      this.fillPage(1)
      this.fillItemsPerPage(value)
      this.loadTasks()
    },
  }
}
</script>

<style scoped lang="scss">
.task {
  a {
    color: rgb(var(--color-black));

    &:hover {
      text-decoration: underline;
    }
  }
}
</style>
