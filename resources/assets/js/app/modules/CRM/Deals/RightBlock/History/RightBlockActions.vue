<template>
  <div class="flex flex-col gap-2">
    <div class="flex gap-2 flex-wrap items-center">
      <yo-select v-model="inputType" :list="inputTypeList"/>
      <template v-if="isTaskAction">
        <span>на</span>
        <yo-date-picker
          v-model="task.plannedDate"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
        />
        <span>для</span>
        <user-select v-model="task.responsibleId"/>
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
              <span
                v-for="name in commentFileNames"
                class="badge badge-info text-sm text-gray-400 items-center flex gap-2"
              >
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
  </div>
</template>
<script>

import {mapActions, mapGetters} from "vuex";
import YoText from "@app/components/_ui/YoText.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import UserSelect from "@/js/api/components/UserSelect.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import ApiDealCommentService from "@/js/api/CRM/DealCommentService";
import CrmService from "@/js/api/CRM/CrmService";

export default {
  name: "RightBlockActions",
  components: {YoSelect, UserSelect, YoDatePicker, YoText},
  data() {
    return {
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
      commentFiles: [],
      commentFileNames: [],
    }
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      taskTypes: 'list/taskTypes',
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
  async created() {
    this.loadTaskTypes().then(() => this.task.typeId = this.taskTypes[0].id)
    this.task.plannedDate = new Date()
  },
  methods: {
    ...mapActions({
      loadDealHistory: 'deal/loadDealHistory',
      loadTaskTypes: 'list/loadTaskTypes',
    }),
    createComment() {
      return ApiDealCommentService.create(this.dealId, this.comment, this.commentFiles).then((response) => {
        this.comment = null
        this.commentFiles = []
        this.commentFileNames = []
        this.$refs.commentFiles.value = ''
        this.loadDealHistory()
      })
    },
    uploadCommentFiles(e) {
      this.commentFiles = e.target.files
      this.commentFileNames = []
      for (let file of this.commentFiles) {
        this.commentFileNames.push(file.name)
      }
    },
    createTask() {
      const data = {
        title: this.taskTypes.find(type => type.id === this.task.typeId).title,
        message: this.comment,
        responsibleId: this.task.responsibleId,
        plannedDate: this.task.plannedDate,
        typeId: this.task.typeId,
      }
      return CrmService.createTaskFromDeal(this.dealId, data).then(() => {
        this.comment = null
        this.task = {
          plannedDate: new Date(),
          responsibleId: null,
          typeId: null,
        };
        this.loadDealHistory()
      })
    },
  }
}
</script>
