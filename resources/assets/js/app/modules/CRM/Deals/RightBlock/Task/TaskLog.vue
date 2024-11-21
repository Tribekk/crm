<template>
  <div
    class="flex flex-col border p-2"
  >
    <div class="flex gap-3">
      <div>{{ record.createdAt | dateTimeSeconds }}</div>
      <div>
        <router-link :to="{name: 'task', params: {id: record.task_id}}" class="task-link">
          {{ title }}: {{ record.task_title }}
        </router-link>&nbsp;
      </div>
    </div>
    <div class="text-gray-400" v-if="isResponsibleChange">
      - {{ responsibleChange }}
    </div>
    <div class="text-gray-400" v-if="isEstimateChange">
      - {{ estimateChange }}
    </div>
    <div>
      Комментарий: <b>{{ record.message }}</b>
    </div>
    <div>
      Инициатор: {{ record.user.fio }}
    </div>
    <div>
      Исполнитель: {{ record.task_responsible_fio }}
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";
import TitleBuilder from "@app/modules/CRM/Tasks/Task/_components/History/LogRecord/TitleBuilder";
import {TaskLogEventType} from "@/js/api/Enums/EnumList";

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
    title() {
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
  },
  methods: {
    getTitle(record) {
      return TitleBuilder.build(record)
    },
  }
}
</script>
<style>
@import "@/js/app/styles/tasks.scss";
</style>
