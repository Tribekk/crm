<template>
  <div>
    <task-log-created v-if="record.type === 'CREATED'" :record="record"/>
    <task-log-status-change v-if="record.type === 'STATUS_CHANGE'" :record="record"/>
    <task-log-responsible-change v-if="record.type === 'RESPONSIBLE_CHANGE'" :record="record"/>
  </div>
</template>
<script>
import TaskLogCreated from "@app/modules/CRM/Deals/RightBlock/Task/TaskLogCreated.vue";
import TaskLogStatusChange from "@app/modules/CRM/Deals/RightBlock/Task/TaskLogStatusChange.vue";
import TaskLogResponsibleChange from "@app/modules/CRM/Deals/RightBlock/Task/TaskLogResponsibleChange.vue";

export default {
  name: "TaskLog",
  components: {TaskLogResponsibleChange, TaskLogStatusChange, TaskLogCreated},
  props: {
    record: {
      required: true,
      type: Object,
    }
  },
}
</script>

