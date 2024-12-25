<template>
  <div class="flex flex-col w-full gap-2">
    <template v-if="canPerform">
      <div class="status-change-container">
        <button
          v-if="canExecuting"
          @click="startTask"
          class="btn btn-primary btn-sm"
          v-tooltip="{content:'Взять задачу в исполнение'}"
        >
          Старт <i class="pi pi-caret-right ml-2 text-sm"/>
        </button>
        <button
          v-if="canPaused"
          @click="pauseTask"
          class="btn btn-secondary btn-sm ml-2"
          v-tooltip="{content:'Поставить исполнение задачи на паузу'}"
        >
          На паузу <i class="pi pi-pause ml-2 text-sm"/>
        </button>
        <button
          v-if="canFinished"
          @click="finishTask"
          class="btn btn-secondary btn-sm ml-2"
          v-tooltip="{content:'Завершить выполнение задачи'}"
        >
          Выполнить <i class="pi pi-check-circle ml-2 text-sm"/>
        </button>
        <button
          v-if="canReturned"
          @click="returnTask"
          class="btn btn-secondary btn-sm ml-2"
          v-tooltip="{content:`Вернуть задачу на доработку пользователю: ${lastChainUser.fio}`}"
        >
          Вернуть <i class="pi pi-replay ml-2 text-sm"/>
        </button>
      </div>
    </template>
    <div class="input-block flex gap-3">
      <yo-text v-model="comment" placeholder="Введите комментарий" class="flex-grow-2"/>
      <yo-button @click="addComment" class-list="action-button" label="Добавить"/>
    </div>
  </div>
</template>
<script>
import {TaskStatus} from "@/js/api/Enums/EnumList";
import _ from "lodash";
import {mapGetters} from "vuex";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoText from "@app/components/_ui/YoText.vue";
import TaskService from "@/js/api/Tasks/TaskService";

export default {
  name: "Controls",
  components: {YoText, YoSelect, YoGroupedSelect},
  props: {
    task: {
      type: Object,
      required: true,
    },
  },
  computed: {
    ...mapGetters({
      assignableUsers: 'tasks/assignableUsers',
      currentUserId: "user/id",
    }),
    canExecuting() {
      return [TaskStatus.NEW.id, TaskStatus.PAUSED.id].includes(this.task.status)
        || (this.task.status === TaskStatus.RETURNED.id && this.task.lastUserIdInChain === this.currentUserId)
    },
    canPaused() {
      return [TaskStatus.NEW.id, TaskStatus.EXECUTING.id].includes(this.task.status)
    },
    canFinished() {
      return [TaskStatus.EXECUTING.id].includes(this.task.status)
    },
    canReturned() {
      return [TaskStatus.EXECUTING.id, TaskStatus.RETURNED.id, TaskStatus.PAUSED.id].includes(this.task.status)
        && !!this.lastChainUser
    },
    lastChainUser() {
      return _.last(this.returnableUsers);
    },
    returnableUsers() {
      return this.assignableUsers.filter(user => this.task.userChain.includes(user.id) && user.id !== this.currentUserId)
    },
    canPerform() {
      return (this.canExecuting || this.canPaused || this.canFinished || this.canReturned)
        && this.currentUserId === this.task.responsibleUser.id
        && !!this.task.estimateString
    },
  },
  data() {
    return {
      TaskStatus,
      comment: null,
      targetStatus: null,
    }
  },
  methods: {
    addComment() {
      return TaskService.addComment(this.task.id, this.comment).then(() => {
        this.comment = null
        this.$emit('change')
      })
    },
    startTask() {
      TaskService.startTask(this.task.id).then(() => {
        this.$emit('change')
      })
    },
    finishTask() {
      TaskService.finishTask(this.task.id).then(() => {
        this.$emit('change')
      })
    },
    pauseTask() {
      TaskService.pauseTask(this.task.id).then(() => {
        this.$emit('change')
      })
    },
    returnTask() {
      TaskService.returnTask(this.task.id, {targetUserId: this.lastChainUser.id}).then(() => {
        this.$emit('change')
      })
    },
  },
}
</script>
