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
      <table v-if="hasOrganizations" class="table table-report table-bid-logs max-md:table-adaptive">
        <thead>
        <tr>
          <th>Наименование</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="organization in organizations">
          <td class="w-full">{{ organization.title }}</td>
          <td>
            <div v-if="$store.getters['user/hasPermission']('directory.write')" class="flex items-center">
              <button class="mr-2 btn btn-sm" @click="showEditModal(organization)">
                Изменить
              </button>
              <button class="btn btn-sm" @click="showConfirmRemoval(organization)">
                Удалить
              </button>
            </div>
          </td>
        </tr>
        </tbody>
      </table>
      <div v-else class="alert alert-secondary mt-4">
        Справочник ваших организаций пуст.
        <span v-if="$store.getters['user/hasPermission']('directory.write')" class="text-underline cursor-pointer"
              @click="showAddModal">
          Добавить организацию
        </span>
      </div>
      <div v-if="$store.getters['user/hasPermission']('directory.write')" class="text-right">
        <button
          class="btn btn-sm btn-primary"
          @click="showAddModal"
        >
          Добавить организацию
        </button>
      </div>
    </div>
    <single-organization
      ref="singleOrganization"
      v-model="singleOrganization"
      @update="loadOrganizations"
    />
  </div>
</template>
<script>

import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import ReturnRoute from "@app/components/ReturnRoute.vue";
import SingleOrganization from "@app/Page/Directories/Organizations/SingleOrganization.vue";
import ApiOrganizationService from "@/js/api/Directories/OrganizationService";

export default {
  name: "Organizations",
  components: {SingleOrganization, ReturnRoute},
  computed: {
    hasOrganizations() {
      return this.organizations.length > 0
    },
  },
  data() {
    return {
      loading: false,
      organizations: [],
      singleOrganization: {
        id: null,
      },
    }
  },
  created() {
    this.loadOrganizations()
  },
  methods: {
    async loadOrganizations() {
      this.loading = true;
      await ApiOrganizationService.all().then(list => this.organizations = list)
      this.loading = false;
    },
    showEditModal(organization) {
      this.singleOrganization = {
        ...organization
      };
      this.$refs.singleOrganization.show();
    },
    showAddModal() {
      this.singleOrganization = {
        id: null
      };
      this.$refs.singleOrganization.show();
    },
    showConfirmRemoval(organization) {
      return ConfirmModal.show({
        title: 'Удаление вашей организации',
        message: `Вы уверены, что хотите удалить организацию "${organization.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await this.delete(organization)
          ConfirmModal.hide()
        },
      })
    },
    delete(organization) {
      return ApiOrganizationService.delete(organization.id).then(() => this.loadOrganizations())
    },
  }
}
</script>
