<template>
  <div class="content">

    <div class="page-head-card full-width__outer">
      <div class="full-width__inner">

        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <router-link
              tabindex="0"
              aria-label="В настройки"
              class="create-bid-dashboard-link"
              :to="{name:'project-settings-index'}"
            >
              <span
                aria-hidden="true"
                class="create-bid-dashboard-link__back"
              >
                <svg focusable="false" width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path
                  fill-rule="evenodd" clip-rule="evenodd"
                  d="M14.121 8.707a1 1 0 0 0-1.414-1.414L8 12l4.707 4.707a1 1 0 0 0 1.414-1.414L10.828 12l3.293-3.293Z"></path>
                </svg>
              </span>
              <span class="create-bid-dashboard-link__title">В настройки</span>
            </router-link>

          </div>
        </div>

      </div>
    </div>

    <div class="content-wrapper">
      <table
        v-if="hasDepartments"
        class="table table-report table-bid-logs max-md:table-adaptive"
      >
        <thead>
        <tr>
          <th>Наименование</th>
        </tr>
        </thead>
        <tbody>
        <tr
          v-for="department in departments"
        >
          <td class="w-full">{{ department.title }}</td>
          <td>
            <yo-button
              @click="showConfirmRemoval(department)"
              label="Удалить"
            />
          </td>
        </tr>
        </tbody>
      </table>
      <yo-button
        @click="showAddDepartmentModal"
        class-list="btn-primary"
        label="Добавить отдел"
      />
    </div>

  </div>
</template>
<script>

import CreateProductHeader from "@app/Page/Bid/Create/_components/CreateProductHeader.vue";
import ApiDepartmentService from "@/js/api/DepartmentService";
import PromptModal from "@app/components/_ui/Modals/PromptModal";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";

export default {
  name: "Departments",
  components: {CreateProductHeader},
  computed: {
    hasDepartments() {
      return this.departments.length > 0
    },
  },
  data() {
    return {
      departments: [],
    }
  },
  created() {
    this.loadDepartments()
  },
  methods: {
    loadDepartments() {
      return ApiDepartmentService.getDepartments().then(list => this.departments = list)
    },
    showAddDepartmentModal() {
      return PromptModal.show({
        title: 'Добавление отдела',
        message: 'Введите наименование отдела',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        isString: true,
        confirmHandler: async title => {
          await this.createDepartment(title)
          this.$toast.success('Успешно')
          PromptModal.hide()
        },
        clickOutside: false,
      });
    },
    createDepartment(title) {
      return ApiDepartmentService.createDepartment({title}).then(() => this.loadDepartments())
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
