<template>
  <div :class="{'text-decoration-line-through': record.status === TaskStatus.FINISHED.id}">
    <task-log-created v-if="record.type === 'CREATED'" :record="record"/>
    <task-log-status-change v-if="record.type === 'STATUS_CHANGE'" :record="record"/>
    <task-log-responsible-change v-if="record.type === 'RESPONSIBLE_CHANGE'" :record="record"/>
    <task-log-estimate-change v-if="record.type === 'ESTIMATE_CHANGE'" :record="record"/>
    <task-comment-log-created v-if="record.type === 'COMMENT_CREATED'" :record="record"/>
  </div>
</template>
<script>
import TaskLogCreated from "@app/modules/CRM/_components/HistoryRecord/Task/TaskLogCreated.vue";
import TaskLogStatusChange from "@app/modules/CRM/_components/HistoryRecord/Task/TaskLogStatusChange.vue";
import TaskLogResponsibleChange from "@app/modules/CRM/_components/HistoryRecord/Task/TaskLogResponsibleChange.vue";
import TaskLogEstimateChange from "@app/modules/CRM/_components/HistoryRecord/Task/TaskLogEstimateChange.vue";
import TaskCommentLogCreated from "@app/modules/CRM/_components/HistoryRecord/Task/TaskCommentLogCreated.vue";
import {TaskStatus} from "@/js/api/Enums/EnumList";

export default {
  name: "TaskLog",
  computed: {
    TaskStatus() {
      return TaskStatus
    }
  },
  components: {
    TaskCommentLogCreated,
    TaskLogEstimateChange,
    TaskLogResponsibleChange,
    TaskLogStatusChange,
    TaskLogCreated
  },
  props: {
    record: {
      required: true,
      type: Object,
    }
  },
}
</script>

