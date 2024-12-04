<template>
  <div class="dashboard grid grid-cols-2 mt-4 gap-2">
    <task-status-dashboard/>
    <task-create-finished-dashboard />
  </div>
</template>
<script>
import TaskStatusDashboard from "@app/modules/CRM/Tasks/Pages/_components/TaskStatusDashboard.vue";
import TaskCreateFinishedDashboard from "@app/modules/CRM/Tasks/Pages/_components/TaskCrearteFinishedDashboard.vue";

export default {
  name: "TaskDashboards",
  components: {
    TaskCreateFinishedDashboard,
    TaskStatusDashboard
  },
}
</script>

<style scoped lang="scss">
.dashboard {
  .dashboard-item {
    min-height: 300px;
  }
}
</style>
