<template>
  <div class="content">
    <div class="page-head-card full-width__outer">
      <div class="full-width__inner">
        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <return-route route="project-directories" title="Список справочников"/>
          </div>
        </div>
      </div>
    </div>
    <div class="content-wrapper">
      <table v-if="hasTypes" class="table table-report table-bid-logs max-md:table-adaptive">
        <thead>
        <tr>
          <th>Наименование</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="type in types">
          <td class="w-full">{{ type.title }}</td>
          <td>
            <yo-button v-if="$store.getters['user/hasPermission']('directory.write')" @click="showConfirmRemoval(type)" label="Удалить"/>
          </td>
        </tr>
        </tbody>
      </table>
      <div v-else class="alert alert-warning">
        Справочник типов задач пуст.
        <span v-if="$store.getters['user/hasPermission']('directory.write')" class="text-underline cursor-pointer" @click="showAddTaskTypeModal">
          Добавить тип задачи
        </span>
      </div>
      <div class="text-right">
        <yo-button
          v-if="$store.getters['user/hasPermission']('directory.write')"
          @click="showAddTaskTypeModal"
          class-list="btn-primary"
          label="Добавить новый тип задачи"
        />
      </div>
    </div>
  </div>
</template>
<script>

import CreateProductHeader from "@app/Page/Bid/Create/_components/CreateProductHeader.vue";
import ApiTaskTypeService from "@/js/api/Directories/TaskTypeService";
import PromptModal from "@app/components/_ui/Modals/PromptModal";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import ReturnRoute from "@app/components/Basic/ReturnRoute.vue";

export default {
  name: "TaskTypes",
  components: {ReturnRoute, CreateProductHeader},
  computed: {
    hasTypes() {
      return this.types.length > 0
    },
  },
  data() {
    return {
      types: [],
    }
  },
  created() {
    this.loadTaskTypes()
  },
  methods: {
    loadTaskTypes() {
      return ApiTaskTypeService.getTaskTypes().then(list => this.types = list)
    },
    showAddTaskTypeModal() {
      return PromptModal.show({
        title: 'Добавление нового типа задачи',
        message: 'Введите наименование типа задачи',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        isString: true,
        confirmHandler: async title => {
          await this.createTaskType(title)
          this.$toast.success('Успешно')
          PromptModal.hide()
        },
        clickOutside: false,
      });
    },
    createTaskType(title) {
      return ApiTaskTypeService.createTaskType({title}).then(() => this.loadTaskTypes())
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
      return ApiTaskTypeService.deleteTaskType(type.id).then(() => this.loadTaskTypes())
    },
  }
}
</script>

<style scoped lang="scss">

.create-bid-dashboard-link {
  display: inline-flex;
  align-items: center;
  padding: 0;
  cursor: pointer;
  outline: none;
  text-decoration: none;
  color: rgb(38, 38, 38);
  background-color: transparent;
  max-width: 100%;
  margin: 16px 16px 8px 0;

  &__title {
    text-align: left;
    font-weight: 400;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
    color: rgb(38, 38, 38);
    margin: 0;
    padding: 0;
  }

  &__back {
    text-decoration: none;
    display: inline-block;
    position: relative;
    overflow: hidden;
    box-sizing: content-box;
    vertical-align: text-top;
    flex: 0 0 auto;
    width: 20px;
    height: 20px;
    margin-right: 8px;
  }
}
</style>
