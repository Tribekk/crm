<template>
  <div
    :class="badgeClass"
    class="task-status-badge badge"
  >
    {{ TaskStatus.from(status).getTitle() }}
  </div>
</template>
<script>
import {TaskStatus} from "@/js/api/Enums/EnumList";

export default {
  name: "TaskStatusBadge",
  props: {
    status: {
      type: String,
      required: true,
    }
  },
  computed: {
    badgeClass() {
      return `task-status-badge__${this.status}`
    },
  },
  data() {
    return {
      TaskStatus,
    }
  },
}
</script>
