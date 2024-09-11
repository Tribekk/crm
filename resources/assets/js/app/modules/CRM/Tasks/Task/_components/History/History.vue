<template>
  <div class="task-history flex-grow-1 gap-3 flex flex-col">
    <div
      v-for="record in history"
      class="flex gap-3 flex-col"
    >

      <comment
        v-if="record.event === 'comment'"
        :record="record"
      />

      <log-record
        v-if="record.event === 'log-record'"
        :record="record"
      />

    </div>
  </div>
</template>
<script>
import LogRecord from "@app/modules/CRM/Tasks/Task/_components/History/LogRecord/LogRecord.vue";
import Comment from "@app/modules/CRM/Tasks/Task/_components/History/Comment/Comment.vue";

export default {
  name: "History",
  components: {Comment, LogRecord},
  props: {
    history: {
      required: true,
      type: Array,
    },
  }
}
</script>
