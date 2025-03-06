<template>
  <div class="flex flex-col w-full gap-2">
    <template v-if="canPerform">
      <div class="flex items-center justify-space-between">
        <div class="status-change-container">
          <button
            v-if="canExecuting"
            v-tooltip="{content:'Взять задачу в исполнение'}"
            class="btn btn-primary btn-sm mr-2"
            @click="startTask"
          >
            Старт <i class="pi pi-caret-right ml-2 text-sm"/>
          </button>
          <button
            v-if="canPaused"
            v-tooltip="{content:'Поставить исполнение задачи на паузу'}"
            class="btn btn-secondary btn-sm mr-2"
            @click="pauseTask"
          >
            На паузу <i class="pi pi-pause ml-2 text-sm"/>
          </button>
          <button
            v-if="canFinished"
            v-tooltip="{content:'Завершить выполнение задачи'}"
            class="btn btn-secondary btn-sm mr-2"
            @click="finishTask"
          >
            Выполнить <i class="pi pi-check-circle ml-2 text-sm"/>
          </button>
          <button
            v-if="canReturned"
            v-tooltip="{
              content: isAuthor
                ? `Вернуть задачу исполнителю: ${lastChainUser.fio}`
                : 'Вернуть задачу на доработку автору'
            }"
            class="btn btn-secondary btn-sm mr-2"
            @click="returnTask"
          >
            Вернуть <i class="pi pi-replay ml-2 text-sm"/>
          </button>
        </div>
        <div
          v-if="task.status === TaskStatus.PAUSED.id || task.status === TaskStatus.EXECUTING.id"
          :class="{
            'text-gray-300': task.status === TaskStatus.PAUSED.id,
            'text-success': task.status === TaskStatus.EXECUTING.id && !isOverdue && !isLittle,
            'text-warning': task.status === TaskStatus.EXECUTING.id && isLittle,
            'text-danger': task.status === TaskStatus.EXECUTING.id && isOverdue,
            'font-bold': task.status === TaskStatus.EXECUTING.id,
          }"
          class="flex items-center gap-2"
        >
          <i class="pi pi-stopwatch"/>
          <p>{{ timeSpentInSeconds | stopwatch }}</p>
        </div>
      </div>
    </template>

    <div class="input-block">
      <div class="grid grid-cols-12 gap-2">
        <div class="col-span-12">
          <yo-text v-model="comment" placeholder="Введите комментарий"/>
        </div>
        <div class="col-span-8 flex flex-wrap items-center gap-1">
          <span v-for="name in commentFileNames" class="badge badge-info text-sm text-gray-400 items-center flex gap-2">
            {{ name }}
          </span>
        </div>
        <div class="col-span-4 flex items-center justify-end gap-2">
          <button class="btn btn-sm" @click="$refs.commentFiles.click()">
            <i class="pi pi-upload mr-3"/>
            Прикрепить файлы
            <input
              ref="commentFiles"
              :multiple="true"
              class="hidden"
              type="file"
              @change="uploadCommentFiles"
            >
          </button>
          <yo-button label="Отправить" @click="addComment" class-list="btn btn-sm btn-primary"/>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import {TaskStatus} from "@/js/api/Enums/EnumList";
import _ from "lodash";
import {mapGetters} from "vuex";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoText from "@app/components/_ui/YoText.vue";
import TaskService from "@/js/api/Tasks/TaskService";
import {stopwatch} from "@/js/api/filters/filters";
import YoFile from "@app/components/_ui/YoFile.vue";
import ApiPersonnelService from "@/js/api/Personnel/PersonnelService";

export default {
  name: "Controls",
  components: {YoFile, YoText, YoSelect, YoGroupedSelect},
  props: {
    task: {
      type: Object,
      required: true,
    },
  },
  async created() {
    await this.loadTodayProductionCalendar()
    this.timeSpentInSeconds = this.task.timeSpentInSeconds
    this.tick()
  },
  filters: {
    stopwatch
  },
  computed: {
    ...mapGetters({
      assignableUsers: 'tasks/assignableUsers',
      currentUserId: "user/id",
    }),
    canExecuting() {
      if (!this.useTimer) return false
      return [TaskStatus.NEW.id, TaskStatus.PAUSED.id].includes(this.task.status)
        || (this.task.status === TaskStatus.RETURNED.id && this.task.lastUserIdInChain === this.currentUserId)
    },
    canPaused() {
      if (this.$store.getters['user/hasPermission']('task.useLimitPause')) {
        if ((this.productionCalendar.type === 'WORKING' || this.productionCalendar.type === 'SHORT') && !this.isDayOf) {
          return false;
        }
      }
      if (!this.useTimer) return false
      return [TaskStatus.NEW.id, TaskStatus.EXECUTING.id].includes(this.task.status)
    },
    canFinished() {
      if (this.task.status === TaskStatus.FINISHED.id) return false
      if (!this.useTimer) return true
      return [TaskStatus.EXECUTING.id].includes(this.task.status)
    },
    canReturned() {
      if (!this.useTimer) return false
      return [TaskStatus.EXECUTING.id, TaskStatus.RETURNED.id, TaskStatus.PAUSED.id].includes(this.task.status)
        && (!this.isAuthor || !!this.lastChainUser)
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
        && (!!this.task.estimateString || !this.useTimer)
    },
    isLittle() {
      if (this.isOverdue) {
        return false;
      }
      return (this.timeSpentInSeconds / (this.task.estimateInMinutes * 60)) > 0.9;
    },
    isOverdue() {
      return this.task.estimateInMinutes * 60 < this.timeSpentInSeconds;
    },
    useTimer() {
      return this.$store.getters['user/hasPermission']('task.useTimer')
    },
    isAuthor() {
      return this.currentUserId === this.task.author.id
    },
  },
  data() {
    return {
      TaskStatus,
      comment: null,
      commentFiles: [],
      commentFileNames: [],
      targetStatus: null,
      timeSpentInSeconds: 0,
      isLock: false,
      productionCalendar: {
        type: null,
        start: null,
        end: null,
      },
      isDayOf: false,
    }
  },
  methods: {
    async loadTodayProductionCalendar() {
      await ApiPersonnelService.getProductionCalendarToday().then(response => {
        this.productionCalendar = {
          type: response.type,
          start: this.moment(response.start),
          end: this.moment(response.end),
        }
        this.calculateDayOf()
      })
    },
    calculateDayOf() {
      this.isDayOf = false;
      if (this.productionCalendar.type === 'FREE') {
        this.isDayOf = true;
      } else {
        const now = this.moment(new Date())
        this.isDayOf = now < this.moment(this.productionCalendar.start)
            || now > this.moment(this.productionCalendar.end)
      }
    },
    addComment() {
      return TaskService.addComment(this.task.id, this.comment, this.commentFiles).then(() => {
        this.comment = null
        this.commentFiles = []
        this.commentFileNames = []
        this.$refs.commentFiles.value = ''
        this.$emit('change')
      })
    },
    startTask() {
      if (this.isLock) return
      this.isLock = true
      TaskService.startTask(this.task.id).then(() => {
        this.$emit('change')
        setTimeout(this.tick, 1000)
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно взять задачу в работу')
      }).finally(() => this.isLock = false)
    },
    finishTask() {
      if (this.isLock) return
      this.isLock = true
      TaskService.finishTask(this.task.id).then(() => {
        this.$emit('change')
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно завершить работу')
      }).finally(() => this.isLock = false)
    },
    pauseTask() {
      if (this.isLock) return
      this.isLock = true
      TaskService.pauseTask(this.task.id).then(() => {
        this.$emit('change')
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно поставить на паузу')
      }).finally(() => this.isLock = false)
    },
    returnTask() {
      if (this.isLock) return
      this.isLock = true
      const targetUserId = this.isAuthor ? this.lastChainUser.id : this.task.author.id;
      TaskService.returnTask(this.task.id, {targetUserId}).then(() => {
        this.$router.push({name: 'tasks'})
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно вернуть задачу')
      }).finally(() => this.isLock = false)
    },
    tick() {
      if (this.task.status !== TaskStatus.EXECUTING.id) {
        return;
      }
      this.timeSpentInSeconds++
      this.calculateDayOf()
      setTimeout(this.tick, 1000)
    },
    uploadCommentFiles(e) {
      this.commentFiles = e.target.files
      this.commentFileNames = []
      for (let file of this.commentFiles) {
        this.commentFileNames.push(file.name)
      }
    },
  },
  watch: {
    'task.timeSpentInSeconds': function () {
      this.timeSpentInSeconds = this.task.timeSpentInSeconds;
    }
  },
}
</script>
