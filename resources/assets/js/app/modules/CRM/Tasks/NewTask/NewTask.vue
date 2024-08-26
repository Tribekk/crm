<template>
  <div>
    <modal
      :clickOutside="false"
      ref="createTaskModal"
    >
      <template v-slot:title>
        Добавить задачу
      </template>
      <template v-slot:body>
        <div class="flex gap-2 flex-col">
          <div class="flex gap-2 grid grid-cols-3">
            <date-time
              v-model="task.plannedDate"
              label="Срок выполнения"
            />
            <yo-grouped-select
              v-model="task.responsibleId"
              :list="assignableUsers"
              group-by-path="department.id"
              group-by-title-path="department.title"
              value-key="id"
              option-key="fio"
              label="Ответственный"
              placeholder="Выберите ответственного"
            />
            <yo-select
              v-model="task.typeId"
              :list="taskTypes"
              value-key="id"
              option-key="title"
              label="Тип"
            />
          </div>
          <yo-text
            v-model="task.message"
            placeholder="Введите текст задачи"
          />
        </div>
      </template>
      <template v-slot:footer>
        <div class="flex gap-2">
          <yo-button
            @click="add"
            :disabled="isAddButtonDisabled"
            label="Создать"
            class-list="btn-primary"
          />
          <yo-button
            @click="hide"
            label="Отмена"
          />
        </div>
      </template>
    </modal>
  </div>
</template>
<script>

import YoText from "@app/components/_ui/YoText.vue";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import YoButton from "@app/components/_ui/YoButton.vue";
import {mapActions, mapGetters} from "vuex";
import DateTime from "@app/components/_ui/DateTime/DateTime.vue";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import TaskService from "@/js/api/Tasks/TaskService";
import {format} from "date-fns";

export default {
  name: "NewTask",
  components: {YoSelect, YoGroupedSelect, DateTime, Modal, YoText, YoButton},
  computed: {
    ...mapGetters({
      taskTypes: 'tasks/types',
      assignableUsers: 'tasks/assignableUsers',
      taskTitleById: 'tasks/titleById',
    }),
    isAddButtonDisabled() {
      return !(this.task.message
        && this.task.plannedDate
        && this.task.responsibleId
        && this.task.typeId)
    },
  },
  created() {
  },
  data() {
    return {
      task: {
        message: null,
        plannedDate: null,
        responsibleId: null,
        typeId: null,
      }
    }
  },
  methods: {
    ...mapActions({
      loadAssignableUsers: 'tasks/loadAssignableUsers',
      loadTaskTypes: 'tasks/loadTypes',
      loadTasks: 'tasks/loadTasks',
    }),
    show() {
      this.loadTaskTypes()
      this.loadAssignableUsers()
      this.$refs.createTaskModal.show()
    },
    hide() {
      this.$refs.createTaskModal.hide()
    },
    add() {
      const data = {
        title: this.taskTitleById(this.task.typeId),
        message: this.task.message,
        responsibleId: this.task.responsibleId,
        plannedDate: format(this.task.plannedDate, 'dd.MM.yyyy HH:mm:ss'),
        typeId: this.task.typeId,
      }

      return TaskService.createTask(data).then(() => {
        this.$refs.createTaskModal.hide()
        this.loadTasks()
      })
    },
  }
}
</script>

<style scoped lang="scss">
::v-deep(.modal) {
  .modal-wrapper {
    .modal-content {
      .modal-body {
        overflow-y: inherit;
      }
    }
  }
}

::v-deep(.yo-select) select,
select {
  height: 1.6rem;
  padding: .1rem .6rem;
}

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
