<template>
  <div class="flex flex-wrap gap-1 right-block-menu p-4 pr-16">
    <button class="btn btn-sm block-menu-item" :class="{'btn-primary': section === 'history'}" @click="select('history')">
      История
    </button>
    <button
      class="btn btn-sm block-menu-item"
      :class="{ 'btn-primary': section === 'tasks', 'mr-3': taskCount !== 0, }"
      @click="select('tasks')"
    >
      Задачи
      <div v-if="taskCount !== 0" class="text-sm badge badge-circle counter badge-primary-2">
        {{ taskCount > 99 ? '99+' : taskCount }}
      </div>
    </button>
  </div>
</template>
<script>
import {mapGetters} from "vuex";

export default {
  name: "RightBlockMenu",
  computed: {
    ...mapGetters({
      company: 'company/company',
    }),
    taskCount() {
      return this.company.taskCount ?? 0
    },
  },
  data() {
    return {
      section: 'history',
    }
  },
  methods: {
    select(section) {
      this.section = section;
      this.$emit('change', section);
    }
  }
}
</script>

<style lang="scss" scoped>
.block-menu-item {
  position: relative;
}

.counter {
  position: absolute;
  top: -12px;
  right: -12px;
  z-index: 11;
}
</style>
