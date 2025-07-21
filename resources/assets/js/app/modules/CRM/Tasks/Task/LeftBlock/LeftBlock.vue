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
            <i
              v-if="$store.getters['user/hasPermission']('task.remove')"
              @click="deleteTask"
              v-tooltip="'Удалить задачу'"
              class="pi pi-trash cursor-pointer ml-2"
            />
          </div>
        </div>
      </div>

      <div class="p-4 mt-2 grid grid-cols-3 gap-2">
        <div class="text-xl text-gray-400 col-span-3">
          Описание
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Автор</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.author.fio }}
          </div>
        </div>
        <div v-if="!!task.curatorUser" class="col-span-1 text-gray-400 flex items-center">Куратор</div>
        <div v-if="!!task.curatorUser" class="col-span-2">
          <div class="inline-text w-full">
            {{ task.curatorUser.fio }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Создана</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.createdAt | dateTimeSeconds }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Срочная</div>
        <div class="col-span-2">
          <yo-checkbox
              v-model="task.isUrgency"
              @input="isUrgencyOnChange"
              :disabled="!$store.getters['user/hasPermission']('task.isUrgency') || !isEditable"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Тип задачи</div>
        <div class="col-span-2">
          <div class="w-full">
            <yo-select
              v-model="task.type.id"
              :list="taskTypes"
              option-key="title"
              value-key="id"
              :disabled="!isEditable"
            />
          </div>
        </div>
        <div class="col-span-3"></div>
        <div
          v-if="task.responsibleUser.useEstimate"
          :class="{'text-danger': !task.estimateString, 'text-gray-400': task.estimateString}"
          class="col-span-1"
        >
          Оценка
        </div>
        <div v-if="task.responsibleUser.useEstimate" class="col-span-2">
          <div class="w-full border-b-0">
            <template v-if="isEditableEstimate">
              <div class="flex gap-2 items-center">
                <yo-input
                  v-mask="'##'"
                  placeholder="00"
                  v-model="taskEstimateHours"
                  @change="estimateStringOnChange"
                />
                ч.
                <yo-input
                  v-mask="'##'"
                  placeholder="00"
                  v-model="taskEstimateMinutes"
                  @change="estimateStringOnChange"
                  class="ml-4"
                />
                мин.
              </div>
              <div v-if="!task.estimateString" class="error_text text-right">
                Необходимо оценить задачу
              </div>
            </template>
            <template v-else>
              {{ task.estimateString }}
            </template>
          </div>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Исполнитель</div>
        <div class="col-span-2">
          <div v-if="!task.responsibleUser.useEstimate || task.estimateString" class="w-full">
            <user-select
              v-model="responsibleUserId"
              :disabled="!isEditableResponsible"
              @input="responsibleUserOnChange"
            />
          </div>
          <div v-else class="inline-text w-full">
            {{ task.responsibleUser.fio }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Задача поставлена</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.responsibleDate | dateTimeSeconds }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Необходимо взять в работу</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.plannedStartDate | dateTimeSeconds }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Взята в работу</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.startDate | dateTimeSeconds }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Необходимо завершить</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.plannedFinishDate | dateTimeSeconds }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Завершена</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.finishDate | dateTimeSeconds }}
          </div>
        </div>
        <template v-if="task.target.type === 'deal'">
          <div class="col-span-1 text-gray-400 flex items-center">Сделка</div>
          <div class="col-span-2">
            <div class="inline-text w-full relative">
              {{ task.target.title }}
              <router-link :to="{name: `crm-deal`, params: {id: task.target.id}}" class="absolute top-0 right-0 target-link">
                <i class="pi pi-arrow-circle-right"/>
              </router-link>
            </div>
          </div>
          <div v-if="!!task.target.company" class="col-span-1 text-gray-400 flex items-center">Компания</div>
          <div v-if="!!task.target.company" class="col-span-2">
            <div class="inline-text w-full relative">
              {{ task.target.company.title }}
              (ИНН {{ task.target.company.inn }}
                <i
                  v-if="task.target.company.inn"
                  v-clipboard="() => task.target.company.inn"
                  v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
                  v-tooltip="{content:'Скопировать ИНН'}"
                  class="pi pi-copy cursor-pointer ml-1"
                  @click.prevent
                />)
              <router-link :to="{name: `crm-company`, params: {id: task.target.company.id}}" class="absolute top-0 right-0 target-link">
                <i class="pi pi-arrow-circle-right"/>
              </router-link>
            </div>
          </div>
        </template>
        <template v-else-if="task.target.type === 'company'">
          <div class="col-span-1 text-gray-400 flex items-center">Компания</div>
          <div class="col-span-2">
            <div class="inline-text w-full relative">
              {{ task.target.title }}
              (ИНН {{ task.target.inn }}
              <i
                v-if="task.target.inn"
                v-clipboard="() => task.target.inn"
                v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
                v-tooltip="{content:'Скопировать ИНН'}"
                class="pi pi-copy cursor-pointer ml-1"
                @click.prevent
              />)
              <router-link :to="{name: `crm-company`, params: {id: task.target.id}}" class="absolute top-0 right-0 target-link">
                <i class="pi pi-arrow-circle-right"/>
              </router-link>
            </div>
          </div>
        </template>
        <div class="col-span-1 text-gray-400 flex items-center">Статус</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ TaskStatus.from(task.status).getTitle() }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Затраченное время</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.timeSpentString || '-' }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Учтённое время</div>
        <div class="col-span-2">
          <div class="inline-text w-full relative">
            {{ task.countedTimeSpentString || '-' }}
            <i class="absolute top-0 right-0 target-link pi pi-refresh cursor-pointer" @click="recalculate"/>
          </div>
        </div>
        <template v-if="$store.getters['user/hasPermission']('task.hasError')">
          <div class="col-span-1 text-gray-400 flex items-center">Отметка об ошибке</div>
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
import UserSelect from "@/js/api/components/UserSelect.vue";
import ApiUserService from "@/js/api/UserService";
import {mask} from 'vue-the-mask';
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";

export default {
  name: "LeftBlock",
  components: {UserSelect, YoSelect, YoGroupedSelect},
  directives: {mask},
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
  async mounted() {
    this.responsibleUserId = this.task.responsibleUser.id
    if (this.task.estimateInMinutes) {
      this.taskEstimateHours = Math.floor(this.task.estimateInMinutes / 60)
      this.taskEstimateMinutes = this.task.estimateInMinutes - (this.taskEstimateHours * 60)
    }
  },
  computed: {
    ...mapGetters({
      task: 'task/task',
      taskTypes: 'list/taskTypes',
    }),
    isEditable() {
      if (!this.$store.getters['user/hasPermission']('task.write')) {
        return false;
      }
      return this.isNew || this.isReturned || this.isReady;
    },
    isEditableEstimate() {
      if (!this.$store.getters['user/hasPermission']('task.estimate.write')) {
        return false;
      }
      return this.isNew || this.isReturned || this.isReady || this.$store.getters['user/hasPermission']('task.estimate.writeEver');
    },
    isEditableResponsible() {
      if (!this.$store.getters['user/hasPermission']('task.responsible.write')) {
        return false;
      }
      return this.isNew || this.isReturned || this.isReady || this.$store.getters['user/hasPermission']('task.responsible.writeEver');
    },
    isFinished() {
      return this.task.status === TaskStatus.FINISHED.id;
    },
    isNew() {
      return this.task.status === TaskStatus.NEW.id;
    },
    isReady() {
      return this.task.status === TaskStatus.READY.id;
    },
    isReturned() {
      return this.task.status === TaskStatus.RETURNED.id;
    },
  },
  methods: {
    ...mapActions({
      recalculateTimes: 'task/recalculateTimes',
    }),
    deleteTask() {
      return ConfirmModal.show({
        title: 'Удаление задачи',
        message: `Вы уверены, что хотите удалить задачу "${this.task.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await TaskService.delete(this.task.id)
          this.$router.push({name: 'tasks'})
          ConfirmModal.hide()
        },
      })
    },
    recalculate() {
      this.recalculateTimes(this.task.id);
    },
    taskTypeOnChange() {
      return TaskService.changeType(this.task.id, {
        typeId: this.task.type.id,
      }).then(() => {
        this.$emit('onTypeChanged')
      }).catch(e => {
        handleRequestException(e, this.$toast, true)
      })
    },
    estimateStringOnChange() {
      this.task.estimateString = `${this.taskEstimateHours}ч ${this.taskEstimateMinutes}мин`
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
    isUrgencyOnChange() {
      return TaskService.changeIsUrgency(this.task.id, {isUrgency: this.task.isUrgency}).then(() => {
        this.$emit('change')
      }).catch(e => {
        handleRequestException(e, this.$toast, true)
      })
    },
    responsibleUserOnChange() {
      return TaskService.changeResponsible(this.task.id, {responsibleUserId: this.responsibleUserId}).then(() => {
        this.$emit('change')
      }).catch(e => {
        handleRequestException(e, this.$toast, true)
      })
    },
  },
  data() {
    return {
      TaskStatus,
      taskEstimateHours: 0,
      taskEstimateMinutes: 0,
      responsibleUserId: null,
    }
  },
  watch: {
    'task.type.id': function () {
      this.taskTypeOnChange();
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
