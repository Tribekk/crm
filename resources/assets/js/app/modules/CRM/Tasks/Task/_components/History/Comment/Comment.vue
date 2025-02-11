<template>
  <div class="flex flex-col border p-2 comment-block">
    <div class="text-gray-400 flex gap-3">
      <div>{{ record.createdAt | dateTimeSeconds }}</div>
      <div>{{ record.user.fio }}</div>
    </div>
    <div class="word-break-all" v-html="record.message" />
  </div>
</template>
<script>
import {format} from "date-fns";

export default {
  name: "Comment",
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
  },
  props: {
    record: {
      type: Object,
      required: true,
    }
  },
}
</script>
