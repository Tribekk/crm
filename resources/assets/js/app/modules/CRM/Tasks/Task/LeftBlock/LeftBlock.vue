<template>
  <div class="left-block flex flex-col overflow-y-auto">
    <div class="flex-grow-1">
      <div class="p-4 bg-primary flex items-center gap-10">
        <div>
          <a @click.prevent="$router.go(-1)" v-tooltip="'Назад'">
            <i class="pi pi-arrow-left text-white"/>
          </a>
        </div>
        <div>
          <div class="text-xl">
            Задача: {{ task.title }}
          </div>
          <div v-if="task.id" class="mt-2">
            #{{ task.id }}
          </div>
        </div>
      </div>

      <div class="p-4 mt-2 grid grid-cols-3 gap-2">
        <div class="text-xl text-gray-400 col-span-3">
          Описание
        </div>
        <div class="col-span-1 text-gray-400">Автор</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.author.fio }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Поставлена</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.createdAt | dateTimeSeconds }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Тип задачи</div>
        <div class="col-span-2">
          <div class="w-full">
            <yo-select
              v-model="task.type.id"
              :list="taskTypes"
              option-key="title"
              value-key="id"
            />
          </div>
        </div>
        <div class="col-span-3"></div>
        <div :class="{'text-danger': !task.estimateString, 'text-gray-400': task.estimateString}" class="col-span-1">
          Оценка
        </div>
        <div class="col-span-2">
          <div class="w-full border-b-0">
            <yo-select
              v-model="task.estimateString"
              :hasErrors="!task.estimateString"
              :list="estimateStringList"
              :disabled="!isNew && !isReturned"
              option-key="title"
              value-key="value"
              @change="estimateStringOnChange"
            />
            <div v-if="!task.estimateString" class="error_text text-right">
              Необходимо оценить задачу
            </div>
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Исполнитель</div>
        <div class="col-span-2">
          <div v-if="task.estimateString" class="w-full">
            <yo-grouped-select
              v-model="responsibleUserId"
              :list="assignableUsers"
              class="col-span-2"
              group-by-path="department.id"
              group-by-title-path="department.title"
              option-key="fio"
              placeholder="Выберите ответственного"
              value-key="id"
              @change="responsibleUserOnChange"
              :disabled="!isNew && !isReturned"
            />
          </div>
          <div v-else class="inline-text w-full">
            {{ task.responsibleUser.fio }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Срок выполнения</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.plannedDate | dateTime }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Задача поставлена</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.responsibleDate | dateTimeSeconds }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Необходимо взять в работу</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.plannedStartDate | dateTimeSeconds }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Взята в работу</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.startDate | dateTimeSeconds }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Необходимо завершить</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.plannedFinishDate | dateTimeSeconds }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Завершена</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.finishDate | dateTimeSeconds }}
          </div>
        </div>
        <template
          v-if="task.target.type"
        >
          <div class="col-span-1 text-gray-400">Объект задачи</div>
          <div class="col-span-2">
            <div class="inline-text w-full relative">
              {{ task.target.title }}
              <router-link :to="{name: `crm-${task.target.type}`, params: {id: task.target.id}}"
                           class="absolute top-0 right-0 target-link">
                <i class="pi pi-arrow-circle-right"/>
              </router-link>
            </div>
          </div>
        </template>
        <div class="col-span-1 text-gray-400">Статус</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ TaskStatus.from(task.status).getTitle() }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Затраченное время</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.timeSpentString || '-' }}
          </div>
        </div>
        <template v-if="isFinished && $store.getters['user/hasPermission']('task.hasError')">
          <div class="col-span-1 text-gray-400">Отметка об ошибке</div>
          <div class="col-span-2">
            <yo-checkbox
              v-model="task.hasError"
              @input="hasErrorOnChange"
            />
          </div>
        </template>
      </div>
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters} from "vuex";
import {format} from "date-fns";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import TaskService from "@/js/api/Tasks/TaskService";
import {handleRequestException} from "@app/util/helper";

export default {
  name: "LeftBlock",
  components: {YoSelect, YoGroupedSelect},
  filters: {
    dateTimeSeconds(value) {
      if (!value) {
        return '-'
      }
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
    dateTime(value) {
      if (!value) {
        return '-'
      }
      return format(new Date(value), 'dd.MM.yyyy HH:mm')
    },
  },
  mounted() {
    this.responsibleUserId = this.task.responsibleUser.id
    this.loadTaskTypes();
  },
  computed: {
    ...mapGetters({
      task: 'task/task',
      taskTypes: 'tasks/types',
      assignableUsers: 'tasks/assignableUsers',
    }),
    isFinished() {
      return this.task.status === TaskStatus.FINISHED.id;
    },
    isNew() {
      return this.task.status === TaskStatus.NEW.id;
    },
    isReturned() {
      return this.task.status === TaskStatus.RETURNED.id;
    },
  },
  methods: {
    ...mapActions({
      loadTaskTypes: 'tasks/loadTypes',
    }),
    changeTaskType() {
      return TaskService.changeType(this.task.id, {
        typeId: this.task.type.id,
      }).then(() => {
        this.$emit('onTypeChanged')
      }).catch(e => {
        handleRequestException(e, this.$toast, true)
      })
    },
    estimateStringOnChange() {
      return TaskService.changeEstimate(this.task.id, {estimateString: this.task.estimateString}).then(() => {
        this.$emit('change')
      }).catch(e => {
        handleRequestException(e, this.$toast, true)
      })
    },
    hasErrorOnChange() {
      return TaskService.changeHasError(this.task.id, {hasError: this.task.hasError}).then(() => {
        this.$emit('change')
      }).catch(e => {
        handleRequestException(e, this.$toast, true)
      })
    },
    responsibleUserOnChange() {
      const data = {
        responsibleUser: {
          id: this.responsibleUserId,
        }
      }
      return TaskService.changeResponsible(this.task.id, data).then(() => {
        this.$emit('change')
      }).catch(e => {
        handleRequestException(e, this.$toast, true)
      })
    },
  },
  data() {
    return {
      TaskStatus,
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
      responsibleUserId: null,
    }
  },
  watch: {
    'task.type.id': function () {
      this.changeTaskType();
    },
    'task.responsibleUser.id': function () {
      this.responsibleUserId = this.task.responsibleUser.id
    },
  },
}
</script>
<style lang="scss" scoped>
::v-deep(.target-link) {
  color: rgb(var(--color-black));

  & svg {
    height: 1rem;
  }
}
</style>
