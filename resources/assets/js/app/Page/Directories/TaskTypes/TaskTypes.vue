<template>
  <div class="content">
    <div class="page-head-card full-width__outer">
      <div class="full-width__inner">
        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <return-route route="directories" title="Список справочников"/>
          </div>
        </div>
      </div>
    </div>
    <div class="content-wrapper">
      <table v-if="hasTaskTypes" class="table table-report table-bid-logs max-md:table-adaptive">
        <thead>
        <tr>
          <th>Наименование</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="type in taskTypes">
          <td class="w-full">{{ type.title }}</td>
          <td>
            <yo-button v-if="$store.getters['user/hasPermission']('directory.write')" label="Удалить"
                       @click="showConfirmRemoval(type)"/>
          </td>
        </tr>
        </tbody>
      </table>
      <div v-else class="alert alert-secondary">
        Справочник типов задач пуст.
        <span v-if="$store.getters['user/hasPermission']('directory.write')" class="text-underline cursor-pointer"
              @click="showAddTaskTypeModal">
          Добавить тип задачи
        </span>
      </div>
      <div class="text-right">
        <yo-button
          v-if="$store.getters['user/hasPermission']('directory.write')"
          class-list="btn-primary"
          label="Добавить новый тип задачи"
          @click="showAddTaskTypeModal"
        />
      </div>
    </div>
  </div>
</template>
<script>

import ApiTaskTypeService from "@/js/api/Directories/TaskTypeService";
import PromptModal from "@app/components/_ui/Modals/PromptModal";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import ReturnRoute from "@app/components/ReturnRoute.vue";
import {mapGetters} from "vuex";

export default {
  name: "TaskTypes",
  components: {ReturnRoute},
  computed: {
    ...mapGetters({
      taskTypes: 'list/taskTypes',
    }),
    hasTaskTypes() {
      return this.taskTypes.length > 0
    },
  },
  async created() {
    this.$loader.show()
    await this.$store.dispatch('list/loadTaskTypes')
    this.$loader.hide()
  },
  methods: {
    showAddTaskTypeModal() {
      return PromptModal.show({
        title: 'Добавление нового типа задачи',
        message: 'Введите наименование типа задачи',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        type: 'string',
        confirmHandler: async title => {
          await this.createTaskType(title)
          this.$toast.success('Успешно')
          PromptModal.hide()
        },
        clickOutside: false,
      });
    },
    createTaskType(title) {
      return ApiTaskTypeService.createTaskType({title}).then(() => this.$store.dispatch('list/loadTaskTypes', true))
    },
    showConfirmRemoval(type) {
      return ConfirmModal.show({
        title: 'Удаление типа задачи',
        message: `Вы уверены, что хотите удалить тип задачи "${type.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await this.deleteTaskType(type)
          ConfirmModal.hide()
        },
      })
    },
    deleteTaskType(type) {
      return ApiTaskTypeService.deleteTaskType(type.id).then(() => this.$store.dispatch('list/loadTaskTypes', true))
    },
  }
}
</script>
