<template>
  <div class="task-box flex flex-col overflow-y-auto">
    <div class="flex-grow-1">
      <div class="p-4 bg-primary">
        <div class="text-xl task-title">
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
            <div class="inline-text w-full">
              <router-link
                v-if="task.target.type === 'deal'"
                :to="{name: 'board', params: {id: task.target.boardId}, query: {dealId: task.target.id}}"
                target="_blank"
              >
                {{ task.target.title }}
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
      </div>
    </div>
  </div>
</template>
<script>
import {mapGetters} from "vuex";
import {format} from "date-fns";
import {TaskStatus} from "@/js/api/Enums/EnumList";

export default {
  name: "LeftBlock",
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
  computed: {
    ...mapGetters({
      task: 'task/task',
    }),
  },
  data() {
    return {
      TaskStatus,
    }
  },
}
</script>

<style scoped lang="scss">
.task-box {
  flex-basis: 450px;
  min-width: 450px;
  height: 100%;

  .task-title {
    min-height: 1rem;
    line-height: 1rem;
  }

  .inline-text {
    border-bottom: 1px solid rgb(var(--color-gray-200));
  }
}

@media (max-width: 480px) {
  .task-box {
    height: auto;
  }
}
</style>
