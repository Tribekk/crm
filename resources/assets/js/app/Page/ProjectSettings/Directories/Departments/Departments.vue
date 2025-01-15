<template>
  <div class="content">
    <div class="page-head-card full-width__outer">
      <div class="full-width__inner">
        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <return-route route="project-directories"  title="Список справочников"/>
          </div>
        </div>
      </div>
    </div>
    <div v-if="!loading" class="content-wrapper">
      <table v-if="hasDepartments" class="table table-report table-bid-logs max-md:table-adaptive">
        <thead>
        <tr>
          <th>Наименование</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="department in departments">
          <td class="w-full">{{ department.title }}</td>
          <td>
            <div v-if="$store.getters['user/hasPermission']('directory.write')" class="flex items-center">
              <yo-button @click="showEditDepartmentModal(department)" label="Изменить" class="mr-2"/>
              <yo-button @click="showConfirmRemoval(department)" label="Удалить"/>
            </div>
          </td>
        </tr>
        </tbody>
      </table>
      <div class="alert alert-secondary mt-4" v-else>
        Справочник отделов пуст.
        <span v-if="$store.getters['user/hasPermission']('directory.write')" class="text-underline cursor-pointer" @click="showAddDepartmentModal">
          Добавить отдел
        </span>
      </div>
      <div v-if="$store.getters['user/hasPermission']('directory.write')" class="text-right">
        <yo-button
          @click="showAddDepartmentModal"
          class-list="btn-primary"
          label="Добавить отдел"
        />
      </div>
    </div>
    <single-department
      ref="singleDepartment"
      :department="singleDepartment"
      @update="loadDepartments"
    />
  </div>
</template>
<script>

import CreateProductHeader from "@app/Page/Bid/Create/_components/CreateProductHeader.vue";
import ApiDepartmentService from "@/js/api/Directories/DepartmentService";
import PromptModal from "@app/components/_ui/Modals/PromptModal";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import ReturnRoute from "@app/components/Basic/ReturnRoute.vue";
import SingleDepartment from "@app/Page/ProjectSettings/Directories/Departments/SingleDepartment.vue";

export default {
  name: "Departments",
  components: {SingleDepartment, ReturnRoute, CreateProductHeader},
  computed: {
    hasDepartments() {
      return this.departments.length > 0
    },
  },
  data() {
    return {
      loading: false,
      departments: [],
      singleDepartment: {
        id: null,
        title: null,
        leader_user_id: null,
        is_managers: false,
        is_analysts: false,
      },
    }
  },
  created() {
    this.loadDepartments()
  },
  methods: {
    async loadDepartments() {
      this.loading = true;
      await ApiDepartmentService.getDepartments().then(list => this.departments = list)
      this.loading = false;
    },
    showEditDepartmentModal(department) {
      this.singleDepartment = {
        ...department
      };
      this.$refs.singleDepartment.show();
    },
    showAddDepartmentModal() {
      this.singleDepartment = {
        id: null,
        title: null,
        leader_user_id: null,
        is_managers: false,
        is_analysts: false,
      };
      this.$refs.singleDepartment.show();
    },
    showConfirmRemoval(department) {
      return ConfirmModal.show({
        title: 'Удаление отдела',
        message: `Вы уверены, что хотите удалить отдел "${department.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await this.deleteDepartment(department)
          ConfirmModal.hide()
        },
      })
    },
    deleteDepartment(department) {
      return ApiDepartmentService.deleteDepartment(department.id).then(() => this.loadDepartments())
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
