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
    isAbleToChangeStatus() {
      return this.targetStatusesList.length > 0
        && this.currentUserId === this.task.responsibleUser.id
        && !!this.task.estimateString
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

      return !this.comment
    },
  },
  data() {
    return {
      TaskStatus,
      comment: null,
      targetStatus: null,
      inputType: 'status',
      returnableUserId: null,
    }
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
  },
  watch: {
    'task.status': {
      immediate: true,
      handler() {
        if (!!this.task.estimateString && this.isAbleToChangeStatus) {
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
