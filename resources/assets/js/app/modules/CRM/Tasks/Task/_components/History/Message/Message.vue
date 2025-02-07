<template>
  <div class="flex flex-col border p-2 comment-block">
    <div class="text-gray-400 flex gap-3">
      <div>{{ task.createdAt | dateTimeSeconds }}</div>
      <div>{{ task.author.fio }}</div>
    </div>
    <div class="word-break-all text-black" v-html="task.message" />
  </div>
</template>
<script>
import {format} from "date-fns";
import {mapGetters} from "vuex";

export default {
  name: "Message",
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
  },
  computed: {
    ...mapGetters({
      task: "task/task",
    }),
  },
}
</script>
