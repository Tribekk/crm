<template>
  <div
    class="flex flex-col p-2"
    :class="{
      'event-block': !isCreated,
      'comment-block': isCreated,
      'border': isCreated,
      'through': record.task.task.status === TaskStatus.FINISHED.id
    }"
  >
    <div class="flex gap-3">
      <div>{{ record.createdAt | dateTimeSeconds }}</div>
      <div>
        <router-link :to="{name: 'task', params: {id: record.task_id}}" class="task-link">
          {{ title }}: {{ record.task_title }}
        </router-link>&nbsp;
      </div>
    </div>
    <div v-if="isResponsibleChange" class="text-gray-400">
      - {{ responsibleChange }}
    </div>
    <div v-if="isEstimateChange" class="text-gray-400">
      - {{ estimateChange }}
    </div>
    <div v-if="!!record.message">
      Комментарий:
      <span v-html="record.message" />
    </div>
    <div v-if="isCreated">
      Инициатор: {{ record.user.fio }}
    </div>
    <div v-if="isCreated">
      Исполнитель: {{ record.task_responsible_fio }}
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";
import TitleBuilder from "@app/modules/CRM/Tasks/Task/_components/History/LogRecord/TitleBuilder";
import {TaskLogEventType, TaskStatus} from "@/js/api/Enums/EnumList";

export default {
  name: "TaskLog",
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
  },
  props: {
    record: {
      required: true,
      type: Object,
    }
  },
  computed: {
    TaskStatus() {
      return TaskStatus
    },
    title() {
      if (this.record.type === TaskLogEventType.IMPORT.id) {
        return TitleBuilder.buildImportTitle(this.record)
      }
      const title = TitleBuilder.buildStatusChangeTitle(this.record)
      return title !== this.record.type ? title : 'Задача изменена';
    },
    isResponsibleChange() {
      return !(!this.record.content.old.responsible_fio || !this.record.content.new.responsible_fio);
    },
    responsibleChange() {
      return TitleBuilder.buildResponsibleChangeTitle(this.record)
    },
    isEstimateChange() {
      return !(!this.record.content.old.estimate_string && !this.record.content.new.estimate_string);

    },
    estimateChange() {
      return TitleBuilder.buildEstimateChangeTitle(this.record)
    },
    isCreated() {
      return this.record.content.new.status === TaskStatus.NEW.id;
    },
  },
  methods: {
    getTitle(record) {
      return TitleBuilder.build(record)
    },
  }
}
</script>
<style>
@import "@app/styles/tasks.scss";
</style>
