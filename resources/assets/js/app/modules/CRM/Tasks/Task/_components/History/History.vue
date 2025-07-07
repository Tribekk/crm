<template>
  <div class="task-history flex-grow-1 gap-3 flex flex-col">
    <div class="flex gap-3 flex-col">
      <message />
    </div>
    <div v-for="(record, i) in history" class="flex gap-3 flex-col">
      <comment v-if="record.event === CrmEventEnum.TASK_COMMENT.id" :record="record" />
      <log-record v-if="record.event === CrmEventEnum.LOG_RECORD.id" :record="record"/>
    </div>
  </div>
</template>
<script>
import LogRecord from "@app/modules/CRM/Tasks/Task/_components/History/LogRecord/LogRecord.vue";
import Comment from "@app/modules/CRM/Tasks/Task/_components/History/Comment/Comment.vue";
import Message from "@app/modules/CRM/Tasks/Task/_components/History/Message/Message.vue";
import {CrmEventEnum} from "@app/modules/CRM/Enum/EnumList";

export default {
  name: "History",
  components: {Message, Comment, LogRecord},
  data() {
    return {
      CrmEventEnum,
    }
  },
  props: {
    history: {
      required: true,
      type: Array,
    },
  }
}
</script>
