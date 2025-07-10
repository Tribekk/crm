<template>
  <div class="flex-grow-1 flex flex-col gap-2">
    <div v-for="record in taskHistory">
      <comment v-if="record.event === CrmEventEnum.TASK_COMMENT.id" :record="record" />
      <task-log v-if="record.event === CrmEventEnum.TASK_LOG_RECORD.id" :record="record" />
    </div>
  </div>
</template>
<script>
import Comment from "@app/modules/CRM/Tasks/Task/_components/History/Comment.vue";
import {CrmEventEnum} from "@app/modules/CRM/Enum/EnumList";
import TaskLog from "@app/modules/CRM/_components/HistoryRecord/Task/TaskLog.vue";

export default {
  name: "History",
  components: {TaskLog, Comment},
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
  },
  computed: {
    taskHistory() {
      return this.history.filter(item => !['CREATED', 'COMMENT_CREATED'].includes(item.type))
    },
  },
}
</script>
