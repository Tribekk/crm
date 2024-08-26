<template>
  <div class="p-4 flex flex-col w-full border border-gray-300 right-block gap-2">
    <div class="task-history flex-grow-1 gap-3 flex flex-col">
      <div
        v-for="record in history"
        class="flex gap-3 flex-col"
      >
        <div
          v-if="record.event === 'comment'"
          class="flex flex-col border p-2 comment-block"
        >
          <div class="text-gray-400 flex gap-3">
            <div>{{ record.createdAt | dateTimeSeconds }}</div>
            <div>{{ record.user.fio }}</div>
          </div>
          <div>
            {{ record.message }}
          </div>
        </div>

        <log-record
          v-if="record.event === 'log-record'"
          :record="record"
        />

      </div>
    </div>

    <div class="flex gap-2 flex-wrap">
      <yo-select
        v-model="inputType"
        :list="inputTypeList"
      />
      <template
        v-if="isStatusInputType"
      >
        <yo-select
          v-model="targetStatus"
          :list="targetStatusesList"
          value-key="id"
          option-key="title"
        />
      </template>
    </div>

    <div class="input-block flex gap-3">
      <yo-text
        v-model="comment"
        class="flex-grow-2"
      />
      <yo-button
        v-if="this.isStatusInputType"
        @click="performAction"
        :label="actionButtonLabel"
        :disabled="isActionButtonDisabled"
        class-list="action-button"
      />
      <yo-button
        @click="addComment"
        v-if="inputType === 'note'"
        class-list="action-button"
        label="Добавить"
      />
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters} from "vuex";
import {format} from "date-fns";
import YoText from "@app/components/_ui/YoText.vue";
import TaskService from "@/js/api/Tasks/TaskService";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import LogRecord from "@app/modules/CRM/Tasks/Task/RightBlock/LogRecord/LogRecord.vue";

export default {
  name: "RightBlock",
  components: {LogRecord, YoText, YoSelect},
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
    dateTime(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm')
    },
  },
  computed: {
    ...mapGetters({
      task: "task/task",
      history: "task/history",
      currentUserId: "user/id",
    }),
    actionButtonLabel() {
      if (this.isStatusInputType && this.targetStatus) {
        return TaskStatus.from(this.targetStatus).getShortTitle()
      } else {
        return 'Добавить'
      }
    },
    isStatusInputType() {
      return this.inputType === 'status'
    },
    isActionButtonDisabled() {
      if (this.isStatusInputType) {
        if (this.task.status === TaskStatus.NEW.id) {
          return false
        }
        if (this.task.status === TaskStatus.PAUSED.id && this.targetStatus === TaskStatus.EXECUTING.id) {
          return false
        }
      }
      return !this.comment
    },
    targetStatusesList() {
      if (this.task.status === TaskStatus.NEW.id) {
        return [TaskStatus.EXECUTING.shortPair()]
      }

      if (this.task.status === TaskStatus.EXECUTING.id) {
        return [
          TaskStatus.FINISHED.shortPair(),
          TaskStatus.PAUSED.shortPair(),
          TaskStatus.RETURNED.shortPair(),
        ];
      }

      if (this.task.status === TaskStatus.PAUSED.id) {
        return [
          TaskStatus.EXECUTING.shortPair(),
        ];
      }

      if (this.task.status === TaskStatus.RETURNED.id) {
        return [
          TaskStatus.EXECUTING.shortPair(),
        ];
      }

      return []
    },
    inputTypeList() {
      const list = [
        {value: 'note', label: 'Примечание'},
      ]

      if (this.targetStatusesList.length > 0) {
        if (
          this.currentUserId === this.task.responsibleUser.id && this.task.status !== TaskStatus.RETURNED.id
          ||
          this.currentUserId === this.task.author.id && this.task.status === TaskStatus.RETURNED.id
        ) {
          list.splice(0, 0, {value: 'status', label: 'Смена статуса'})
        }
      }

      return list
    },
  },
  data() {
    return {
      TaskStatus,
      comment: null,
      targetStatus: null,
      inputType: 'status',
    }
  },
  methods: {
    ...mapActions({
      'loadTasks': 'tasks/loadTasks',
      'loadTask': "task/loadTask",
      'loadTaskHistory': "task/loadTaskHistory",
    }),
    addComment() {
      return TaskService.addComment(this.task.id, this.comment).then(() => {
        this.loadTaskHistory(this.task.id)
        this.comment = null
      })
    },
    performAction() {
      let action = null

      if (this.targetStatus === TaskStatus.EXECUTING.id) {
        action = TaskService.startTask(this.task.id, {message: this.comment})
      } else if (this.targetStatus === TaskStatus.FINISHED.id) {
        action = TaskService.finishTask(this.task.id, {message: this.comment})
      } else if (this.targetStatus === TaskStatus.PAUSED.id) {
        action = TaskService.pauseTask(this.task.id, {message: this.comment})
      } else if (this.targetStatus === TaskStatus.RETURNED.id) {
        action = TaskService.returnTask(this.task.id, {message: this.comment})
      }

      if (action === null) {
        return
      }

      action.then(() => {
        this.loadTask(this.task.id)
        this.loadTaskHistory(this.task.id)
        this.comment = null
        this.loadTasks()
      })
    },
  },
  watch: {
    'task.status': {
      immediate: true,
      handler() {
        this.inputType = this.inputTypeList[0].value

        if (this.inputType === 'status') {
          this.targetStatus = this.targetStatusesList[0]?.id ?? null
        }
      },
    },
  }
}
</script>

<style scoped lang="scss">
.right-block {
  background: rgb(var(--color-gray-50));
}

.comment-block {
  background: rgb(var(--color-white));
}

.action-button {
  min-width: 7rem;
  height: 100%;
}

::v-deep(.yo-select) select,
select {
  height: 1.6rem;
  padding: .1rem .6rem;
}
</style>
