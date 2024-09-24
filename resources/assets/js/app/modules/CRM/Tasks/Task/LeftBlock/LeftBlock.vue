<template>
  <div class="left-block flex flex-col overflow-y-auto">
    <div class="flex-grow-1">
      <div class="p-4 bg-primary">
        <div class="text-xl">
          Задача: {{ task.title }}
        </div>
        <div
          v-if="task.id"
          class="mt-2"
        >
          #{{ task.id }}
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
          <div class="inline-text w-full">
            <yo-select
              v-model="task.type.id"
              :list="taskTypes"
              value-key="id"
              option-key="title"
            />
          </div>
        </div>
        <div class="mt-4 col-span-3"></div>
        <div class="col-span-1 text-gray-400">Исполнитель</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.responsibleUser.fio }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Срок выполнения</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.plannedDate | dateTime }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Взята в работу</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.startDate | dateTimeSeconds }}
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
              <router-link
                :to="{name: `crm-${task.target.type}`, params: {id: task.target.id}}"
                class="absolute top-0 right-0 target-link"
              >
                <svg-share/>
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
        <div class="col-span-1 text-gray-400">Оценка</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.estimateString || '-' }}
          </div>
        </div>
        <div class="col-span-1 text-gray-400">Затраченное время</div>
        <div class="col-span-2">
          <div class="inline-text w-full">
            {{ task.timeSpentString || '-' }}
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters} from "vuex";
import {format} from "date-fns";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import SvgShare from "@app/components/svg/SvgShare.vue";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import TaskService from "@/js/api/Tasks/TaskService";
import {handleRequestException} from "@app/util/helper";

export default {
  name: "LeftBlock",
  components: {YoSelect, YoGroupedSelect, SvgShare},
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
    this.loadTaskTypes();
  },
  computed: {
    ...mapGetters({
      task: 'task/task',
      taskTypes: 'tasks/types',
    }),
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
  },
  data() {
    return {
      TaskStatus,
    }
  },
  watch: {
    'task.type.id': function () {
      this.changeTaskType();
    }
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
