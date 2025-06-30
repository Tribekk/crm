<template>
  <div id="dealRightSection" class="p-4 pt-4 flex flex-col w-full border border-gray-300 right-block gap-2 overflow-y-auto">
    <right-block-menu @change="selectSection"/>
    <template v-if="currentSection === 'main'">
      <div class="flex-grow-1 gap-3 flex flex-col">
<!--        <div v-for="record in history" class="flex gap-3 flex-col">-->
<!--          <bid-created-event v-if="record.event === 'bid-created'" :record="record"/>-->
<!--          <bid-status-change-event v-else-if="record.event === 'bid-status-change'" :record="record"/>-->
<!--        </div>-->
        <div v-for="comment in comments" class="flex gap-3 flex-col">
          <comment :dealId="dealId" :record="comment" />
        </div>
      </div>
      <div class="flex gap-2 flex-wrap items-center">
        <yo-select
          v-model="inputType"
          :list="inputTypeList"
        />
        <template v-if="isTaskAction">
          <span>на</span>
          <yo-date-picker
            v-model="task.plannedDate"
            format="DD.MM.YYYY"
            placeholder="дд.мм.гггг"
            position="right"
          />
          <span>для</span>
          <user-select
            v-model="task.responsibleId"
          />
          <yo-select
            v-model="task.typeId"
            :list="taskTypes"
            option-key="title"
            value-key="id"
          />
        </template>
      </div>
      <div class="input-block">
        <template v-if="isNoteAction">
          <div class="grid grid-cols-12 gap-2">
            <div class="col-span-12">
              <yo-text v-model="comment" placeholder="Введите комментарий" :rows="10"/>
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
              <button
                :disabled="isActionButtonDisabled"
                class="btn btn-sm btn-primary"
                @click="createComment"
              >
                Отправить
              </button>
            </div>
          </div>
        </template>
        <template v-else>
          <div class="grid grid-cols-12 gap-2">
            <div class="col-span-12">
              <yo-text
                v-model="comment"
                :disabled="isCommentingDisabled"
                class="flex-grow-2"
                placeholder="Введите комментарий"
                :rows="10"
              />
            </div>
            <div class="col-span-12 flex items-center justify-end gap-2">
              <button
                :disabled="isActionButtonDisabled"
                class="btn btn-sm btn-primary"
                @click="createTask"
              >
                Поставить
              </button>
            </div>
          </div>
        </template>
      </div>
    </template>
    <right-block-task v-else-if="currentSection === 'tasks'" />
    <right-block-mail v-else-if="currentSection === 'mails'" />
    <right-block-call v-else-if="currentSection === 'calls'" />
    <right-block-calculator v-else-if="currentSection === 'calculator'" />
  </div>
</template>
<script>
import YoText from "@app/components/_ui/YoText.vue";
import {mapActions, mapGetters} from "vuex";
import {format} from "date-fns";
import CrmService from "@/js/api/CRM/CrmService";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import TaskLog from "@app/modules/CRM/Deals/RightBlock/Task/TaskLog.vue";
import BidCreatedEvent from "@app/modules/CRM/Deals/RightBlock/Main/Bid/BidCreatedEvent.vue";
import Comment from "@app/modules/CRM/Deals/RightBlock/Main/Comment/Comment.vue";
import BidStatusChangeEvent from "@app/modules/CRM/Deals/RightBlock/Main/Bid/BidStatusChangeEvent.vue";
import RightBlockMenu from "@app/modules/CRM/Deals/RightBlock/RightBlockMenu.vue";
import RightBlockMail from "@app/modules/CRM/Deals/RightBlock/Mail/RightBlockMail.vue";
import UserSelect from "@/js/api/components/UserSelect.vue";
import ApiUserService from "@/js/api/UserService";
import RightBlockCall from "@app/modules/CRM/Deals/RightBlock/Call/RightBlockCall.vue";
import RightBlockTask from "@app/modules/CRM/Deals/RightBlock/Task/RightBlockTask.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import ApiDealCommentService from "@/js/api/CRM/DealCommentService";
import RightBlockCalculator from "@app/modules/CRM/Deals/RightBlock/Calculator/RightBlockCalculator.vue";

export default {
  name: "RightBlock",
  components: {
    YoDatePicker,
    RightBlockTask,
    RightBlockCall,
    UserSelect,
    RightBlockMail,
    RightBlockMenu,
    BidStatusChangeEvent,
    Comment, BidCreatedEvent, TaskLog, YoGroupedSelect, YoSelect, YoText,
    RightBlockCalculator,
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
      taskTypes: 'tasks/types',
      taskTitleById: 'tasks/titleById',
      dealMails: 'deal/dealMails',
      dealCalls: 'deal/dealCalls',
    }),
    dealId() {
      return this.$route.params.id
    },
    isCommentingDisabled() {
      return !this.dealId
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
    isNoteAction() {
      return this.inputType === 'note'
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
      comments: [],
      commentFiles: [],
      commentFileNames: [],
    }
  },
  async created() {
    if (this.dealId) {
      this.getComments().then(() => this.scrollToBottom())
    }
    this.task.typeId = this.taskTypes[0].id
    if (!this.task.plannedDate) {
      this.task.plannedDate = new Date()
    }
  },
  methods: {
    ...mapActions({
      loadDealHistory: 'deal/loadDealHistory',
    }),
    selectSection(section) {
      this.currentSection = section;
    },
    getComments() {
      return ApiDealCommentService.get(this.dealId).then((response) => {
        this.comments = response
      })
    },
    createComment() {
      return ApiDealCommentService.create(this.dealId, this.comment, this.commentFiles).then((response) => {
        this.comments.push(response)
        this.comment = null
        this.commentFiles = []
        this.commentFileNames = []
        this.$refs.commentFiles.value = ''
      })
    },
    createTask() {
      const data = {
        title: this.taskTitleById(this.task.typeId),
        message: this.comment,
        responsibleId: this.task.responsibleId,
        plannedDate: this.task.plannedDate,
        typeId: this.task.typeId,
      }
      return CrmService.createTaskFromDeal(this.dealId, data).then(() => {
        this.loadDealHistory()
        this.comment = null
        this.task = {
          plannedDate: new Date(),
          responsibleId: null,
          typeId: null,
        };
      })
    },
    uploadCommentFiles(e) {
      this.commentFiles = e.target.files
      this.commentFileNames = []
      for (let file of this.commentFiles) {
        this.commentFileNames.push(file.name)
      }
    },
    scrollToBottom() {
      const section = document.getElementById("dealRightSection")
      section.scrollTop = section.scrollHeight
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
