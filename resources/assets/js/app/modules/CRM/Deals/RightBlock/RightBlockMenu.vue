<template>
  <div class="flex flex-wrap gap-1 right-block-menu p-4 pr-16">
    <button class="btn btn-sm block-menu-item" :class="{'btn-primary': section === 'main'}" @click="select('main')">
      История сделки
    </button>
    <button class="btn btn-sm block-menu-item" :class="{'btn-primary': section === 'tasks'}" @click="select('tasks')">
      Задачи
      <div v-if="taskCount !== 0" class="text-sm badge badge-circle counter badge-primary-2">
        {{ taskCount > 99 ? '99+' : taskCount }}
      </div>
    </button>
    <button
      v-for="mail in dealMails"
      @click="select(mail.email)"
      class="btn btn-sm block-menu-item"
      :class="{'pr-4': mail.items.length !== 0, 'btn-primary': section === mail.email }"
    >
      {{ mail.email }}
      <div v-if="mail.items.length !== 0" class="text-sm badge badge-circle counter badge-primary-2">
        {{ mail.items.length > 99 ? '99+' : mail.items.length }}
      </div>
    </button>
    <button
      v-for="call in dealCalls"
      @click="select(call.phone)"
      class="btn btn-sm block-menu-item"
      :class="{'pr-4': call.items.length !== 0, 'btn-primary': section === call.phone }"
    >
      {{ call.phone }}
      <div
        v-if="call.items.length !== 0"
        class="text-sm badge badge-circle counter badge-primary-2"
      >
        {{ call.items.length > 99 ? '99+' : call.items.length }}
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
      deal: 'deal/deal',
      dealMails: 'deal/dealMails',
      dealCalls: 'deal/dealCalls',
    }),
    taskCount() {
      return this.deal.taskCount
    },
  },
  data() {
    return {
      section: 'main',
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
