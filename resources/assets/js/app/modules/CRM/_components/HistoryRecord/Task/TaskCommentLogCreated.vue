<template>
  <div>
    <div class="flex flex-col text-sm px-2">
      <div class="text-gray-400">
        <div class="flex items-top gap-3">
          <div class="flex flex-col">
            <div>{{ record.created_at | dateTimeSeconds }}</div>
            <div class="text-gray-300">{{ record.user.fio }}</div>
          </div>
          <div class="flex flex-col">
            <div>
              <router-link
                :to="{name: 'task', params: {id: record.task_id}}"
                class="flex items-center gap-2"
              >
                <div v-if="!!record.task_type" class="badge badge-primary">
                  {{ record.task_type }}
                </div>
                <b>Оставлено примечание</b>
              </router-link>
            </div>
            <router-link
              :to="{name: 'task', params: {id: record.task_id}}"
              class="word-break-all flex items-center gap-2 mt-2"
            >
              <div v-html="record.comment" class="text-underline"></div>
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";
import {TaskLogEventType} from "@/js/api/Enums/EnumList";

export default {
  name: "TaskCommentLogCreated",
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
}
</script>

