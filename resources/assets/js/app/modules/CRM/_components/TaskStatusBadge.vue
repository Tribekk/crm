<template>
  <div
    :class="badgeClass"
    class="badge"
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
      return `task-badge__${this.status}`
    },
  },
  data() {
    return {
      TaskStatus,
    }
  },
}
</script>

<style scoped lang="scss">
.task-badge {
  &__NEW {
    background: #00b2ff;
  }

  &__EXECUTING {
    background: #ffd91b;
  }

  &__PAUSED {
    background: #f5dcd8;
  }

  &__RETURNED {
    background: #f0b0b0;
  }

  &__FINISHED {
    background: #71a863;
  }
}
</style>
