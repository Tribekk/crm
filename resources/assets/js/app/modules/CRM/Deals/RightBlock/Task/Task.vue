<template>
  <div
    class="flex flex-col border p-2 gap-2"
  >
    <div class="flex gap-3 justify-content-between">
      <div class="flex flex-grow-1 gap-3">
        <div class="text-gray-400">
          {{ record.createdAt | dateTimeSeconds }}
        </div>
        <div>
          <router-link :to="{name: 'task', params: {id: record.id}}" class="task-link">Задача</router-link>&nbsp;
          <span>{{ record.type.title }}:</span>&nbsp;
          <span>{{ record.message }}</span>
        </div>
      </div>
      <task-status-badge :status="record.status"/>
    </div>
    <div>
      <div>
        Исполнитель: {{ record.responsibleUser.fio }}
      </div>
      <div class="flex justify-content-between">
        <div class="flex-grow-1">
          <span>
            Затрачено времени: {{ record.timeSpentString || '0м' }}
          </span>
        </div>
        <div class="text-right">
          <span
            @click="toggleTaskFolding"
            class="pointer"
          >
            <svg-arrow-down v-if="!isTaskUnfolded"/>
            <svg-arrow-up v-else/>
          </span>
        </div>
      </div>

    </div>
    <line-loader v-if="isTaskLoading"/>
    <div
      v-if="isTaskLoaded"
      class="flex flex-col gap-2"
    >
      <controls
        :task="task"
        @onCommentAdded="onCommentAdded"
        @onActionPerformed="onActionPerformed"
        @onResponsibleChanged="onResponsibleChanged"
      />
      <history :history="history"/>
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";
import TaskStatusBadge from "@app/modules/CRM/_components/TaskStatusBadge.vue";
import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";
import SvgArrowUp from "@app/components/svg/SvgArrowUp.vue";
import TaskService from "@/js/api/Tasks/TaskService";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import History from "@app/modules/CRM/Tasks/Task/_components/History/History.vue";
import Controls from "@app/modules/CRM/Tasks/Task/_components/Controls/Controls.vue";

export default {
  name: "Task",
  components: {History, LineLoader, SvgArrowUp, SvgArrowDown, TaskStatusBadge, Controls},
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
    dateTime(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm')
    },
  },
  props: {
    record: {
      type: Object,
      required: true,
    }
  },
  computed: {
    taskId() {
      return this.record.id
    },
    isTaskLoaded() {
      return this.task.id !== undefined
    }
  },
  data() {
    return {
      isTaskLoading: false,
      isTaskUnfolded: false,
      task: {},
      history: [],
    }
  },
  methods: {
    toggleTaskFolding() {
      this.isTaskUnfolded = !this.isTaskUnfolded
      if (this.isTaskUnfolded) {
        this.loadTask()
        this.loadTaskHistory()
      } else {
        this.resetTask()
      }
    },
    loadTask() {
      this.isTaskLoading = true
      return TaskService.getTask(this.taskId)
        .then(data => this.task = data)
        .finally(() => this.isTaskLoading = false)
    },
    loadTaskHistory() {
      return TaskService.getTaskHistory(this.taskId)
        .then(data => this.history = data)
    },
    resetTask() {
      this.task = {}
      this.history = []
    },
    onCommentAdded() {
      this.loadTaskHistory()
      this.$emit('onAction')
    },
    onActionPerformed() {
      this.loadTask()
      this.loadTaskHistory()
      this.$emit('onAction')
    },
    onResponsibleChanged() {
      this.loadTask()
      this.loadTaskHistory()
      this.$emit('onAction')
    },
  },
}
</script>
<style>
@import "@/js/app/styles/tasks.scss";
</style>
