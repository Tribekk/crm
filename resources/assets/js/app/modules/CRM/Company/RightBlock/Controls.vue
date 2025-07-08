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
          <div class="col-span-12 flex items-center justify-end gap-2">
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
import CrmCompanyService from "@/js/api/CRM/CrmCompanyService";

export default {
  name: "Control",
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
    }
  },
  computed: {
    ...mapGetters({
      company: 'company/company',
      taskTypes: 'list/taskTypes',
    }),
    companyId() {
      return this.$route.params.id
    },
    isCommentingDisabled() {
      return !this.companyId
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
      loadTaskTypes: 'list/loadTaskTypes',
      loadCompanyHistory: "company/loadCompanyHistory",
    }),
    createComment() {
      return CrmCompanyService.addCompanyComment(this.companyId, this.comment).then(() => {
        this.comment = null;
        this.loadCompanyHistory(this.companyId);
      })
    },
    createTask() {
      const data = {
        title: this.taskTypes.find(type => type.id === this.task.typeId).title,
        message: this.comment,
        responsibleId: this.task.responsibleId,
        plannedDate: this.task.plannedDate,
        typeId: this.task.typeId,
      }
      return CrmCompanyService.createTaskFromCompany(this.companyId, data).then(() => {
        this.comment = null
        this.task = {
          plannedDate: new Date(),
          responsibleId: null,
          typeId: null,
        };
        this.loadCompanyHistory(this.companyId);
      })
    },
  }
}
</script>
