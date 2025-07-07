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
              <button class="btn btn-sm mr-2" @click="showEditDepartmentModal(department)">
                Изменить
              </button>
              <button class="btn btn-sm" @click="showConfirmRemoval(department)">
                Удалить
              </button>
            </div>
          </td>
        </tr>
        </tbody>
      </table>
      <div v-else class="alert alert-secondary mt-4">
        Справочник отделов пуст.
        <span v-if="$store.getters['user/hasPermission']('directory.write')" class="text-underline cursor-pointer"
              @click="showAddDepartmentModal">
          Добавить отдел
        </span>
      </div>
      <div v-if="$store.getters['user/hasPermission']('directory.write')" class="text-right">
        <button
          class="btn btn-primary btn-sm"
          label="Добавить отдел"
          @click="showAddDepartmentModal"
        >
          Добавить отдел
        </button>
      </div>
    </div>
    <single-department
      ref="singleDepartment"
      :department="singleDepartment"
      @update="$store.dispatch('list/loadDepartments', true)"
    />
  </div>
</template>
<script>

import ApiDepartmentService from "@/js/api/Directories/DepartmentService";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import ReturnRoute from "@app/components/ReturnRoute.vue";
import SingleDepartment from "@app/Page/Directories/Departments/SingleDepartment.vue";
import {mapGetters} from "vuex";

export default {
  name: "Departments",
  components: {SingleDepartment, ReturnRoute},
  computed: {
    ...mapGetters({
      departments: 'list/departments',
    }),
    hasDepartments() {
      return this.departments.length > 0
    },
  },
  data() {
    return {
      loading: false,
      singleDepartment: {
        id: null,
        title: null,
        leader_user_id: null,
      },
    }
  },
  async created() {
    this.$loader.show()
    await this.$store.dispatch('list/loadDepartments')
    this.$loader.hide()
  },
  methods: {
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
      return ApiDepartmentService.deleteDepartment(department.id).then(() => this.$store.dispatch('list/loadDepartments', true))
    },
  }
}
</script>
