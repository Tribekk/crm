<template>
  <div class="flex flex-col border p-2 comment-block">
    <div class="text-gray-400 flex gap-3">
      <div>{{ record.createdAt | dateTimeSeconds }}</div>
      <div>{{ record.user.fio }}</div>
    </div>
    <div>
      {{ record.message }}
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";

export default {
  name: "CommentEvent",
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

