<template>
  <div v-if="!!record.before && record.after">
    <div class="flex flex-col text-sm px-2">
      <div class="text-gray-400">
        <div class="flex items-top gap-3">
          <div class="flex flex-col">
            <div>{{ record.created_at | dateTimeSeconds }}</div>
            <div class="text-gray-300">{{ record.user.fio }}</div>
          </div>
          <div>
            <div>
              <router-link
                :to="{name: 'task', params: {id: record.task_id}}"
                class="flex items-center gap-2"
              >
                <div v-if="!!record.task_type" class="badge badge-primary">
                  {{ record.task_type }}
                </div>
                <b>Статус изменён</b>
              </router-link>
            </div>
            <div class="flex items-center mt-2">
              <div class="badge badge-info" :style="{'background-color':record.before.color}">
                {{ record.before.title }}
              </div>
              <i class="pi pi-angle-right text-sm mx-1" />
              <div class="badge badge-info" :style="{'background-color':record.after.color}">
                {{ record.after.title }}
              </div>
            </div>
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
  name: "TaskLogStatusChange",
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
}
</script>

