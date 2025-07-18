<template>
  <div :class="{'text-decoration-line-through': record.status === TaskStatus.FINISHED.id}">
    <div class="flex flex-col text-sm px-2">
      <div class="text-gray-400">
        <div class="flex items-top gap-3">
          <div class="flex flex-col">
            <div>{{ record.createdAt | dateTimeSeconds }}</div>
            <div class="text-gray-300">{{ record.user.fio }}</div>
          </div>
          <div class="flex flex-col">
            <div>
              <router-link
                :to="{name: 'task', params: {id: record.task_id}}"
                class="flex items-center gap-2"
              >
                <div v-if="!!record.task.responsible && record.task.is_special" class="badge badge-danger">
                  {{ record.task.responsible }}
                </div>
                <div v-if="!!record.task_type" class="badge badge-primary">
                  {{ record.task_type }}
                </div>
                <b>Создана задача</b>
              </router-link>
              <span v-if="!!record.task.responsible && !record.task.is_special"> для {{ record.task.responsible }}</span>
              <span v-if="!!record.task.planned_date"> на {{ record.task.planned_date | dateTime }}</span>
              <span v-if="!!record.task.status"> в статусе "{{ record.task.status.title }}"</span>
            </div>
            <router-link
              :to="{name: 'task', params: {id: record.task_id}}"
              class="word-break-all flex items-center gap-2 mt-2"
            >
              <div v-html="record.task.message" class="text-underline"></div>
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";
import {TaskStatus} from "@/js/api/Enums/EnumList";

export default {
  name: "TaskLogCreated",
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
    dateTime(value) {
      return format(new Date(value), 'dd.MM.yyyy')
    },
  },
  props: {
    record: {
      required: true,
      type: Object,
    }
  },
  data() {
    return {
      TaskStatus
    }
  }
}
</script>

