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
        <template v-if="targetStatus === TaskStatus.RETURNED.id">
          <yo-grouped-select
            v-model="returnableUserId"
            :list="returnableUsers"
            group-by-path="department.id"
            group-by-title-path="department.title"
            value-key="id"
            option-key="fio"
            class="col-span-2"
            placeholder="Выберите ответственного"
          />
        </template>
      </template>
      <template v-else-if="inputType === 'change-responsible-user'">
        <div
          v-if="task.status === TaskStatus.NEW.id"
          class="flex gap-2"
        >
          <span>на</span>
          <yo-grouped-select
            v-model="responsibleUserId"
            :list="assignableUsers"
            group-by-path="department.id"
            group-by-title-path="department.title"
            value-key="id"
            option-key="fio"
            class="col-span-2"
            placeholder="Выберите ответственного"
          />
          <span>оценка</span>
          <yo-input
            v-model="task.estimateString"
            class="estimate-string-input"
            placeholder="1д 1ч 1м"
          />
        </div>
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
      <yo-button
        @click="changeResponsibleUser"
        v-if="inputType === 'change-responsible-user'"
        :disabled="isActionButtonDisabled"
        class-list="action-button"
        label="Назначить"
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
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import {handleRequestException} from "@app/util/helper";
import _ from 'lodash';

export default {
  name: "RightBlock",
  components: {YoGroupedSelect, LogRecord, YoText, YoSelect},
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
      assignableUsers: 'task/assignableUsers',
    }),
    isAbleToChangeStatus() {
      return this.targetStatusesList.length > 0
        && this.currentUserId === this.task.responsibleUser.id
        && this.hasEstimate
    },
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
        if (this.targetStatus === TaskStatus.EXECUTING.id) {
          return false
        }
      }

      if (this.inputType === 'change-responsible-user') {
        return String(this.task.estimateString).trim() === ''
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
        if (this.task.lastUserIdInChain === this.currentUserId) {
          return [
            TaskStatus.EXECUTING.shortPair(),
            TaskStatus.RETURNED.shortPair(),
          ];
        } else {
          return [
            TaskStatus.RETURNED.shortPair(),
          ];
        }
      }

      return []
    },
    inputTypeList() {
      const list = []

      if (this.task.status === TaskStatus.NEW.id) {
        list.push({value: 'change-responsible-user', label: 'Назначить'})
      }

      if (this.isAbleToChangeStatus) {
        list.push({value: 'status', label: 'Действие'})
      }

      list.push({value: 'note', label: 'Примечание'})

      return list
    },
    hasEstimate() {
      return this.task.estimateInMinutes !== null
    },
    lastChainUser() {
      return _.last(this.returnableUsers);
    },
    returnableUsers() {
      return this.assignableUsers
        .filter(user => this.task.userChain.includes(user.id) && user.id !== this.currentUserId)
    },
  },
  data() {
    return {
      TaskStatus,
      comment: null,
      targetStatus: null,
      inputType: 'status',
      responsibleUserId: null,
      returnableUserId: null,
    }
  },
  created() {
    this.responsibleUserId = this.task.responsibleUser.id
  },
  methods: {
    ...mapActions({
      loadTasks: 'tasks/loadTasks',
      loadTask: "task/loadTask",
      loadTaskHistory: "task/loadTaskHistory",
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
        action = TaskService.returnTask(this.task.id, {message: this.comment, targetUserId: this.returnableUserId})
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
    changeResponsibleUser() {
      const data = {
        responsibleUser: {
          id: this.responsibleUserId,
        },
        message: this.comment,
        estimateString: this.task.estimateString,
      }
      return TaskService.changeResponsible(this.task.id, data)
        .then(() => {
          this.comment = null
          this.loadTask(this.task.id)
          this.loadTaskHistory(this.task.id)
        })
        .catch(e => {
          handleRequestException(e, this.$toast, true)
        })
    },
  },
  watch: {
    'task.status': {
      immediate: true,
      handler() {
        if (this.hasEstimate && this.isAbleToChangeStatus) {
          this.inputType = 'status'
        } else {
          this.inputType = this.inputTypeList[0].value
        }

        if (this.inputType === 'status') {
          this.targetStatus = this.targetStatusesList[0]?.id ?? null
        }
      },
    },
    'lastChainUser.id'(value) {
      if (value) {
        this.returnableUserId = value
      }
    }
  }
}
</script>
