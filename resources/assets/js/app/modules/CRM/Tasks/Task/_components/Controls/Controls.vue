<template>
  <div class="flex flex-col w-full gap-2">
    <template>
      <div class="flex items-center justify-space-between">
        <div class="status-change-container">
          <button
            v-if="canExecuting"
            v-tooltip="{content:'Взять задачу в исполнение'}"
            class="btn btn-primary btn-sm mr-2"
            @click="startTask"
          >
            {{ isPause ? 'Продолжить выполнение' : 'Старт' }}
          </button>
          <button
            v-if="canPaused"
            v-tooltip="{content:'Поставить исполнение задачи на паузу'}"
            class="btn btn-secondary btn-sm mr-2"
            @click="pauseTask"
          >
            На паузу
          </button>
          <button
            v-if="canLunch"
            v-tooltip="{content:'Начало обеда'}"
            class="btn btn-secondary btn-sm mr-2"
            @click="lunchTask"
          >
            Обед
          </button>
          <button
            v-if="canCheck"
            v-tooltip="{content:'Отправить куратору на проверку'}"
            class="btn btn-secondary btn-sm mr-2"
            @click="checkTask"
          >
            На проверку
          </button>
          <button
            v-if="canVerified"
            v-tooltip="{content:'Проверена. Отправить исполнителю'}"
            class="btn btn-secondary btn-sm mr-2"
            @click="verifiedTask"
          >
            Проверено
          </button>
          <button
            v-if="canReady"
            v-tooltip="{content:'Отправить на исполнение'}"
            class="btn btn-secondary btn-sm mr-2"
            @click="readyTask"
          >
            Готова к работе
          </button>
          <button
            v-if="canNotRelevant"
            v-tooltip="{content:'Не актуальна'}"
            class="btn btn-secondary btn-sm mr-2"
            @click="notRelevantTask"
          >
            Не актуальна
          </button>
          <button
            v-if="canReturned"
            v-tooltip="'Вернуть задачу на доработку автору'"
            class="btn btn-secondary btn-sm mr-2"
            @click="returnTask"
          >
            Вернуть
          </button>
          <button
            v-if="canFinished"
            v-tooltip="{content:'Завершить выполнение задачи'}"
            class="btn btn-primary btn-sm mr-2"
            @click="finishTask"
          >
            Выполнить
          </button>
        </div>
        <!-- Таймер исполнения задачи -->
        <div
          v-if="isExecuting || isCheck || isVerified"
          :class="{
            'text-gray-300': isCheck || isVerified,
            'text-success': isExecuting && !isOverdue && !isLittle,
            'text-warning': isExecuting && isLittle,
            'text-danger': isExecuting && isOverdue,
            'font-bold': isExecuting,
          }"
          class="flex items-center gap-2"
        >
          <i class="pi pi-stopwatch"/>
          <p>{{ timeSpentInSeconds | stopwatch }}</p>
        </div>
        <!-- Таймер паузы  -->
        <div v-else-if="isPause" class="text-gray-300 flex items-center gap-2">
          <i class="pi pi-stopwatch"/>
          <p>{{ pauseInSeconds | stopwatch }}</p>
        </div>
        <!-- Таймер обеда -->
        <div v-if="isLunch" class="flex items-center gap-2 text-warning font-bold">
          Обед
          <i class="pi pi-stopwatch"/>
          <p>{{ restLunchInSeconds | stopwatch }}</p>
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
    this.restLunchInSeconds = this.task.responsibleUser.restLunch
    this.pauseInSeconds = this.task.pauseInSeconds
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
    canReady() {
      return this.task.status === TaskStatus.RETURNED.id
        && this.isAuthor
    },
    canExecuting() {
      return this.useTimer
        && (!this.task.responsibleUser.lunch || (this.task.responsibleUser.lunch?.finished_at ?? false))
        && [TaskStatus.READY.id, TaskStatus.PAUSED.id, TaskStatus.VERIFIED.id].includes(this.task.status)
        && this.isResponsible
        && !this.task.responsibleUser.checkTask
        && (!this.task.responsibleUser.verifiedTask || this.task.responsibleUser.verifiedTask.id === this.task.id)
    },
    canPaused() {
      if (this.$store.getters['user/hasPermission']('task.useLimitPause')) {
        if ((this.productionCalendar.type === 'WORKING' || this.productionCalendar.type === 'SHORT') && !this.isDayOf) {
          return false;
        }
      }
      return this.useTimer
        && [TaskStatus.EXECUTING.id].includes(this.task.status)
        && this.isResponsible
    },
    canLunch() {
      return this.useTimer
        && [TaskStatus.EXECUTING.id].includes(this.task.status)
        && this.isResponsible
        && !this.task.responsibleUser.lunch
    },
    canCheck() {
      return this.task.status === TaskStatus.EXECUTING.id
        && this.isResponsible
    },
    canVerified() {
      return this.task.status === TaskStatus.CHECK.id
        && this.isCurator
    },
    canNotRelevant() {
      return this.task.status === TaskStatus.RETURNED.id
        &&this.isAuthor
    },
    canFinished() {
      if (!this.useTimer) {
        return [TaskStatus.NEW.id, TaskStatus.READY.id].includes(this.task.status)
          && this.isResponsible
      }
      return [TaskStatus.EXECUTING.id].includes(this.task.status)
          && this.isResponsible
    },
    canReturned() {
      return [TaskStatus.EXECUTING.id, TaskStatus.PAUSED.id, TaskStatus.READY.id].includes(this.task.status)
        && (!this.task.responsibleUser.lunch || (this.task.responsibleUser.lunch?.finished_at ?? false))
        && this.isResponsible
    },
    isExecuting() {
      return this.task.status === TaskStatus.EXECUTING.id
    },
    isLunch() {
      return this.task.status === TaskStatus.LUNCH.id
    },
    isPause() {
      return this.task.status === TaskStatus.PAUSED.id
    },
    isCheck() {
      return this.task.status === TaskStatus.CHECK.id
    },
    isVerified() {
      return this.task.status === TaskStatus.VERIFIED.id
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
    isResponsible() {
      return this.currentUserId === this.task.responsibleUser.id
    },
    isCurator() {
      return this.currentUserId === this.task.curatorUser.id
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
      restLunchInSeconds: 0,
      pauseInSeconds: 0,
      isLock: false,
      productionCalendar: {
        type: null,
        start: null,
        end: null,
      },
      isDayOf: false,
      isTick: false,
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
    readyTask() {
      if (this.isLock) return
      this.isLock = true
      TaskService.readyTask(this.task.id).then(() => {
        this.$emit('change')
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно сменить статус задаче')
      }).finally(() => this.isLock = false)
    },
    startTask() {
      if (this.isLock) return
      this.isLock = true
      TaskService.startTask(this.task.id).then(() => {
        this.$emit('change')
        if (!this.isTick) setTimeout(this.tick, 1000)
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно взять задачу в работу')
      }).finally(() => this.isLock = false)
    },
    pauseTask() {
      if (this.isLock) return
      this.isLock = true
      TaskService.pauseTask(this.task.id).then(() => {
        this.$emit('change')
        if (!this.isTick) setTimeout(this.tick, 1000)
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно поставить на паузу')
      }).finally(() => this.isLock = false)
    },
    lunchTask() {
      if (this.isLock) return
      this.isLock = true
      TaskService.lunchTask(this.task.id).then(() => {
        this.$emit('change')
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно изменить статус')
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
    returnTask() {
      if (this.isLock) return
      this.isLock = true
      TaskService.returnTask(this.task.id, {}).then(() => {
        this.$router.push({name: 'tasks'})
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно вернуть задачу')
      }).finally(() => this.isLock = false)
    },
    checkTask() {
      if (this.isLock) return
      this.isLock = true
      TaskService.checkTask(this.task.id).then(() => {
        this.$emit('change')
        if (!this.isTick) setTimeout(this.tick, 1000)
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно отправить на проверку')
      }).finally(() => this.isLock = false)
    },
    verifiedTask() {
      if (this.isLock) return
      this.isLock = true
      TaskService.verifiedTask(this.task.id).then(() => {
        this.$emit('change')
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно сменить статус задаче')
      }).finally(() => this.isLock = false)
    },
    notRelevantTask() {
      if (this.isLock) return
      this.isLock = true
      TaskService.notRelevantTask(this.task.id).then(() => {
        this.$emit('change')
      }).catch((response) => {
        this.$toast.error(response.data.message ?? 'Невозможно сменить статус задаче')
      }).finally(() => this.isLock = false)
    },
    tick() {
      this.isTick = true
      if (this.isLunch) {
        this.restLunchInSeconds--
        if (this.restLunchInSeconds <= 0) {
          this.$emit('change')
        }
        setTimeout(this.tick, 1000)
        return;
      }
      if (this.isPause) {
        this.pauseInSeconds++
        setTimeout(this.tick, 1000)
        return;
      }
      if (!this.isExecuting && !this.isCheck && !this.isVerified) {
        this.isTick = false
        return;
      }
      this.timeSpentInSeconds++
      const now = this.moment(new Date())
      if (now >= this.moment(this.productionCalendar.end) && this.$store.getters['user/hasPermission']('task.useAutoPause')) {
        this.$emit('change')
      }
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
    },
    'task.pauseInSeconds': function () {
      this.pauseInSeconds = this.task.pauseInSeconds;
    },
    'task.responsibleUser.restLunch': function () {
      this.restLunchInSeconds = this.task.responsibleUser.restLunch;
    },
  },
}
</script>
