<template>
  <div class="p-4 pt-20 flex flex-col w-full border border-gray-300 right-block gap-2 overflow-y-auto">
    <right-block-menu @change="selectSection"/>
    <template v-if="currentSection === 'main'">
      <div class="flex-grow-1 gap-3 flex flex-col">
        <div v-for="record in history" class="flex gap-3 flex-col">
          <comment-event v-if="record.event === 'comment'" :record="record"/>
          <task-log v-else-if="record.event === 'task-log-record'" :record="record"/>
          <bid-created-event v-else-if="record.event === 'bid-created'" :record="record"/>
          <bid-status-change-event v-else-if="record.event === 'bid-status-change'" :record="record"/>
          <event v-else :record="record"/>
        </div>
      </div>
      <div class="flex gap-2 flex-wrap items-center">
        <yo-select
          v-model="inputType"
          :list="inputTypeList"
        />
        <template v-if="isTaskAction">
          <span>на</span>
          <date-time
            v-model="task.plannedDate"
          />
          <span>для</span>
          <user-select
            v-model="task.responsibleId"
            :options="assignableUserOptions"
          />
          <yo-select
            v-model="task.typeId"
            :list="taskTypes"
            option-key="title"
            value-key="id"
          />
        </template>
      </div>
      <div class="input-block flex gap-3">
        <yo-text
          v-model="comment"
          :disabled="isCommentingDisabled"
          class="flex-grow-2"
          placeholder="Введите комментарий"
        />
        <button
          v-if="isTaskAction"
          :disabled="isActionButtonDisabled"
          class="btn action-button"
          @click="createTask"
        >
          Поставить
        </button>
        <button
          v-else
          :disabled="isActionButtonDisabled"
          class="btn action-button"
          @click="addComment"
        >
          Добавить
        </button>
      </div>
    </template>
    <template v-else>
      <right-block-mail v-model="currentSection" />
    </template>
  </div>
</template>
<script>
import YoText from "@app/components/_ui/YoText.vue";
import {mapActions, mapGetters} from "vuex";
import {endOfDay, format} from "date-fns";
import CrmService from "@/js/api/CRM/CrmService";
import YoSelect from "@/js/api/components/YoSelect.vue";
import DateTime from "@app/components/_ui/DateTime/DateTime.vue";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import Task from './Main/Task/Task.vue'
import TaskLog from "@app/modules/CRM/Deals/RightBlock/Main/Task/TaskLog.vue";
import BidCreatedEvent from "@app/modules/CRM/Deals/RightBlock/Main/Bid/BidCreatedEvent.vue";
import CommentEvent from "@app/modules/CRM/Deals/RightBlock/Main/Comment/CommentEvent.vue";
import Event from "@app/modules/CRM/Deals/RightBlock/Main/Event.vue";
import BidStatusChangeEvent from "@app/modules/CRM/Deals/RightBlock/Main/Bid/BidStatusChangeEvent.vue";
import RightBlockMenu from "@app/modules/CRM/Deals/RightBlock/RightBlockMenu.vue";
import RightBlockMail from "@app/modules/CRM/Deals/RightBlock/Mail/RightBlockMail.vue";
import UserSelect from "@/js/api/components/UserSelect.vue";
import ApiUserService from "@/js/api/UserService";

export default {
  name: "RightBlock",
  components: {
    UserSelect,
    RightBlockMail,
    RightBlockMenu,
    BidStatusChangeEvent,
    Event, CommentEvent, BidCreatedEvent, TaskLog, YoGroupedSelect, DateTime, YoSelect, YoText, Task
  },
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
      deal: 'deal/deal',
      history: 'deal/dealHistory',
      assignableUsers: 'deal/assignableUsers',
      taskTypes: 'tasks/types',
      taskTitleById: 'tasks/titleById',
    }),
    isCommentingDisabled() {
      return !this.deal.id;
    },
    isActionButtonDisabled() {
      let allowed = !this.isCommentingDisabled
      if (this.isTaskAction) {
        allowed = allowed && this.isTaskDataFilled
      } else {
        allowed = allowed && this.isCommentDataFilled
      }
      return !allowed
    },
    isTaskDataFilled() {
      return this.task.plannedDate
        && this.task.responsibleId
        && this.task.typeId
        && this.comment
    },
    isCommentDataFilled() {
      return !!this.comment
    },
    isTaskAction() {
      return this.inputType === 'task'
    },
  },
  data() {
    return {
      currentSection: 'main',
      comment: null,
      inputType: 'note',
      inputTypeList: [
        {value: 'task', label: 'Задача'},
        {value: 'note', label: 'Примечание'},
      ],
      task: {
        plannedDate: null,
        responsibleId: null,
        typeId: null,
      },
      assignableUserOptions: [],
    }
  },
  async created() {
    this.assignableUserOptions = await ApiUserService.getGroupByDepartment();
    if (this.deal.id) {
      this.loadDealHistory();
    }
    this.task.typeId = this.taskTypes[0].id
    if (!this.task.plannedDate) {
      this.task.plannedDate = endOfDay(new Date())
    }
  },
  methods: {
    ...mapActions({
      loadDealHistory: 'deal/loadDealHistory',
    }),
    selectSection(section) {
      this.currentSection = section;
    },
    addComment() {
      return CrmService.addDealComment(this.deal.id, this.comment).then(() => {
        this.loadDealHistory()
        this.comment = null
      })
    },
    createTask() {
      const data = {
        title: this.taskTitleById(this.task.typeId),
        message: this.comment,
        responsibleId: this.task.responsibleId,
        plannedDate: format(this.task.plannedDate, 'yyyy-MM-dd HH:mm:ss'),
        typeId: this.task.typeId,
      }
      return CrmService.createTaskFromDeal(this.deal.id, data).then(() => {
        this.loadDealHistory()
        this.comment = null
        this.task = {
          plannedDate: endOfDay(new Date()),
          responsibleId: null,
          typeId: null,
        };
      })
    },
  }
}
</script>
<style lang="scss" scoped>
::v-deep(.calendar-selector) {
  input[type=text].form-control {
    height: 1.6rem;
    padding: 0.5rem .1rem 0.5rem 2.2rem;
  }

  .calendar-icon {
    left: .2rem;
  }

  .date-clear {
    top: inherit;
  }
}
</style>
