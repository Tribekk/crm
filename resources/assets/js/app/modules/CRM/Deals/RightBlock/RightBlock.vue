<template>
  <div class="p-4 flex flex-col w-full border border-gray-300 right-block gap-2 overflow-y-auto">
    <div class="flex-grow-1 gap-3 flex flex-col">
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

        <task-log
          v-else-if="record.event === 'task-log-record'"
          :record="record"
        />

        <div
          v-if="record.event === 'bid-created'"
          class="flex gap-1 p-2 flex-col"
        >
          <div class="flex gap-3">
            <div class="text-gray-400">
              {{ record.createdAt | dateTimeSeconds }}
            </div>
            <div>
              Создана новая заявка на YoFin
              <a
                :href="record.content.link"
                target="_blank"
                class="text-decoration-underline text-black"
              >
                №{{ record.content.bidId }}
              </a>
            </div>
          </div>
        </div>

        <div v-else class="flex gap-1 p-2 flex-col">
          <div class="flex gap-3">
            <div class="text-gray-400">
              {{ record.createdAt | dateTimeSeconds }}
            </div>
            <div>
              {{ record.eventTitle }}
            </div>
            <div v-if="hasContent(record)">
              <span
                @click="toggleContent(record)"
                class="text-gray-400 cursor-pointer text-decoration-underline"
              >
                {{ contentActionTitle(record) }}
              </span>
            </div>
          </div>
          <div
            v-if="isExpanded(record)"
            class="border border-gray-300 p-3"
          >
            <div v-for="(value, key) in record.content">
              <div>Изменено поле: <b>{{ key }}</b></div>
              <div class="mt-2">
                <div><span class="text-gray-400">Было:</span> {{ parseValue(value[0]) }}</div>
                <div><span class="text-gray-400">Стало:</span> {{ parseValue(value[1]) }}</div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
    <div class="flex gap-2 flex-wrap">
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
        <yo-grouped-select
          v-model="task.responsibleId"
          :list="assignableUsers"
          group-by-path="department.id"
          group-by-title-path="department.title"
          value-key="id"
          option-key="fio"
          class="col-span-2"
          placeholder="Выберите ответственного"
        />
        <yo-select
          v-model="task.typeId"
          :list="taskTypes"
          value-key="id"
          option-key="title"
        />
      </template>
    </div>
    <div class="input-block flex gap-3">
      <yo-text
        v-model="comment"
        :disabled="isCommentingDisabled"
        placeholder="Введите комментарий"
        class="flex-grow-2"
      />
      <button
        v-if="isTaskAction"
        @click="createTask"
        :disabled="isActionButtonDisabled"
        class="btn action-button"
      >
        Поставить
      </button>
      <button
        v-else
        @click="addComment"
        :disabled="isActionButtonDisabled"
        class="btn action-button"
      >
        Добавить
      </button>
    </div>
  </div>
</template>
<script>
import YoText from "@app/components/_ui/YoText.vue";
import {mapActions, mapGetters} from "vuex";
import {endOfDay, format} from "date-fns";
import SvgSend from "@app/components/svg/SvgSend.vue";
import CrmService from "@/js/api/CRM/CrmService";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import DateTime from "@app/components/_ui/DateTime/DateTime.vue";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import Task from './Task/Task.vue'
import TaskLog from "@app/modules/CRM/Deals/RightBlock/Task/TaskLog.vue";

export default {
  name: "RightBlock",
  components: {TaskLog, YoGroupedSelect, DateTime, YoSelect, SvgSend, YoText, Task},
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
      comment: null,
      expandedRecords: [],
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
  created() {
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
    hasContent(record) {
      return Object.values(record.content).length > 0;
    },
    toggleContent(record) {
      if (this.expandedRecords.includes(record.id)) {
        const index = this.expandedRecords.findIndex(item => item === record.id)
        this.expandedRecords.splice(index, 1)
      } else {
        this.expandedRecords.push(record.id);
      }
    },
    contentActionTitle(record) {
      return this.isExpanded(record) ? 'Свернуть' : 'Развернуть'
    },
    isExpanded(record) {
      return this.expandedRecords.includes(record.id);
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
    parseValue(value) {
      if (value === null || value === undefined) {
        return 'Нет данных'
      }
      if (typeof value === 'boolean') {
        return value ? 'Да' : 'Нет'
      }
      if (String(value).trim() === '') {
        return 'Нет данных'
      }
      return value
    },
    onTaskAction() {
      this.loadDealHistory()
    },
  }
}
</script>
<style scoped lang="scss">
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
