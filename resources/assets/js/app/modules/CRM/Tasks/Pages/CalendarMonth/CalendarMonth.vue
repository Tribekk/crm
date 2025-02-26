<template>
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
        <div class="flex flex-col h-full z-10">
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
</template>

<script>
import {endOfMonth, format, startOfMonth} from "date-fns"
import {mapActions, mapGetters, mapMutations} from "vuex"
import _ from 'lodash'
import {moreTextFilter} from "@/js/api/filters/filters";

export default {
  name: 'CalendarMonth',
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
    }),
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
  data() {
    return {
      masks: {
        weekdays: 'WWW',
      },
    };
  },
  methods: {
    ...mapMutations({
      fillFilter: 'tasks/fillFilter',
    }),
    ...mapActions({
      loadTasks: 'tasks/loadTasks',
    }),
    open(taskId) {
      this.$router.push({name: 'task', params: {id: taskId}})
    },
    getBlockClass(status) {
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
