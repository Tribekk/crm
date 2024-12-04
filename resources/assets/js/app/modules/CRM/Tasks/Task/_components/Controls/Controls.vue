<template>
  <div class="flex flex-col w-full gap-2">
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
          <yo-select
            class="estimate-string-input"
            :list="estimateStringList"
            v-model="task.estimateString"
            value-key="value"
            option-key="title"
          />
        </div>
      </template>
    </div>

    <div class="input-block flex gap-3">
      <yo-text
        v-model="comment"
        placeholder="Введите комментарий"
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
import {TaskStatus} from "@/js/api/Enums/EnumList";
import _ from "lodash";
import {mapGetters} from "vuex";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoText from "@app/components/_ui/YoText.vue";
import TaskService from "@/js/api/Tasks/TaskService";
import {handleRequestException} from "@app/util/helper";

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
    actionButtonLabel() {
      if (this.isStatusInputType && this.targetStatus) {
        return TaskStatus.from(this.targetStatus).getShortTitle()
      } else {
        return 'Добавить'
      }
    },
    targetStatusesList() {
      if (this.task.status === TaskStatus.NEW.id) {
        return [TaskStatus.EXECUTING.shortPair(), TaskStatus.PAUSED.shortPair()]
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
    lastChainUser() {
      return _.last(this.returnableUsers);
    },
    returnableUsers() {
      return this.assignableUsers
        .filter(user => this.task.userChain.includes(user.id) && user.id !== this.currentUserId)
    },
    hasEstimate() {
      return this.task.estimateInMinutes !== null
    },
    isAbleToChangeStatus() {
      return this.targetStatusesList.length > 0
        && this.currentUserId === this.task.responsibleUser.id
        && this.hasEstimate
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
  },
  data() {
    return {
      TaskStatus,
      comment: null,
      targetStatus: null,
      inputType: 'status',
      responsibleUserId: null,
      returnableUserId: null,
      estimateStringList: [
        {value: '15м', title: '15 минут'},
        {value: '30м', title: '30 минут'},
        {value: '1ч', title: '1 час'},
        {value: '1ч 30м', title: '1 час 30 минут'},
        {value: '2ч', title: '2 часа'},
        {value: '3ч', title: '3 часа'},
        {value: '4ч', title: '4 часа'},
        {value: '5ч', title: '5 часов'},
        {value: '6ч', title: '6 часов'},
        {value: '7ч', title: '7 часов'},
        {value: '8ч', title: '8 часов'},
        {value: '9ч', title: '9 часов'},
        {value: '12ч', title: '12 часов'},
        {value: '15ч', title: '15 часов'},
        {value: '18ч', title: '18 часов'},
      ],
    }
  },
  created() {
    this.responsibleUserId = this.task.responsibleUser.id
  },
  methods: {
    addComment() {
      return TaskService.addComment(this.task.id, this.comment).then(() => {
        this.comment = null
        this.$emit('onCommentAdded')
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
        this.comment = null
        this.$emit('onActionPerformed')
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
          this.$emit('onResponsibleChanged')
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
