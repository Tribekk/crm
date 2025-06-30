<template>
  <div class="flex flex-wrap gap-1 right-block-menu p-4 pr-16">
    <button class="btn btn-sm block-menu-item" :class="{'btn-primary': section === 'main'}" @click="select('main')">
      История сделки
    </button>
    <button
      class="btn btn-sm block-menu-item"
      :class="{
        'btn-primary': section === 'tasks',
        'mr-3': taskCount !== 0,
      }"
      @click="select('tasks')"
    >
      Задачи
      <div v-if="taskCount !== 0" class="text-sm badge badge-circle counter badge-primary-2">
        {{ taskCount > 99 ? '99+' : taskCount }}
      </div>
    </button>
    <button
      class="btn btn-sm block-menu-item"
      :class="{
        'btn-primary': section === 'mails',
        'mr-3': mailCount !== 0,
      }"
      @click="select('mails')"
    >
      Email
      <div v-if="mailCount !== 0" class="text-sm badge badge-circle counter badge-primary-2">
        {{ mailCount > 99 ? '99+' : mailCount }}
      </div>
    </button>
    <button
      class="btn btn-sm block-menu-item"
      :class="{
        'btn-primary': section === 'calls',
        'mr-3': callCount !== 0,
      }"
      @click="select('calls')"
    >
      Звонки
      <div v-if="callCount !== 0" class="text-sm badge badge-circle counter badge-primary-2">
        {{ callCount > 99 ? '99+' : callCount }}
      </div>
    </button>

    <button
      class="btn btn-sm block-menu-item"
      :class="{
        'btn-primary': section === 'calculator'
      }"
      @click="select('calculator')"
    >
      Калькулятор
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
    }),
    taskCount() {
      return this.deal.taskCount ?? 0
    },
    mailCount() {
      return this.deal.mailCount ?? 0
    },
    callCount() {
      return this.deal.callCount ?? 0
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
