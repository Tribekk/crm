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
              <yo-button class="mr-2" label="Изменить" @click="showEditModal(organization)"/>
              <yo-button label="Удалить" @click="showConfirmRemoval(organization)"/>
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
        <yo-button
          class-list="btn-primary"
          label="Добавить организацию"
          @click="showAddModal"
        />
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
import ReturnRoute from "@app/components/Basic/ReturnRoute.vue";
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

<style lang="scss" scoped>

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
