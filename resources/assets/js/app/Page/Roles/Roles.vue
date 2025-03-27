<template>
  <div class="content">
    <div class="flex justify-space-between">
      <div>
        <h1 class="inline-block vertical-align-middle">Роли</h1>
      </div>
      <div v-if="$store.getters['user/hasPermission']('role.write')" class="text-right">
        <router-link :to="{name:'role-create'}" class="btn btn-outline-primary ">
          <i class="pi pi-user-plus mr-2"/>
          Роль
        </router-link>
      </div>
    </div>
    <div class="py-4 pr-2 mt-6">
      <div class="row">
        <div class="col-12">
          <div class="flex justify-space-between items-center">
            <input
              v-model="searchFilter"
              autocomplete="off"
              class="form-control w-full box _md_small mr-2"
              placeholder="Поиск по наименованию роли"
              type="text"
              @input="searchFilterChange"
            >
            <yo-button
              :disabled="!searchFilter"
              class="btn btn-sm mr-4"
              label="Очистить"
              @click="searchFilterClear"
            />
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-12 mt-4">
          <line-loader v-if="loading"/>
          <template v-else-if="!isEmpty">
            <table class="table table-report max-md:table-adaptive table-users text-sm">
              <thead>
              <tr>
                <th>Наименование роли</th>
                <th></th>
              </tr>
              </thead>
              <tbody>
              <tr v-for="role in roles" :key="role.name">
                <td data-col-name="name">
                  <div>{{ role.name }}</div>
                </td>
                <td>
                  <div v-if="$store.getters['user/hasPermission']('role.write')" class="flex items-center justify-end">
                    <router-link :to="{name: 'single-role', params: {id: role.id} }" class="btn btn-outline-primary ">
                      Изменить
                    </router-link>
                    <button class="btn ml-1 btn-outline-secondary" @click="confirmDelete(role)">
                      Удалить
                    </button>
                  </div>
                </td>
              </tr>
              </tbody>
            </table>
            <div class="flex justify-space-between items-center">
              <yo-pagination
                v-model="page"
                :pageCount="pagination.lastPage"
              />
              <yo-number-items-per-page v-model="limit"/>
            </div>
          </template>
          <div v-else class="alert alert-secondary mt-4">
            Не найдено ни одной роли для заданных параметров фильтрации. Вы можете
            <yo-button
              class="btn btn-sm mx-2"
              label="очистить фильтр"
              @click="searchFilterClear"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import ApiPermissionService from "@/js/api/PermissionService";
import _ from "lodash";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";

export default {
  name: 'Roles',
  data() {
    return {
      loading: false,
      roles: [],
      searchFilter: null,
      page: 1,
      limit: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
      debounce: _.debounce(this.reload, 300, {trailing: true}),
    }
  },
  components: {
    YoNumberItemsPerPage,
    YoPagination,
    LineLoader
  },
  mounted() {
    if (sessionStorage.getItem('roles.page')) {
      this.page = parseInt(sessionStorage.getItem('roles.page'), 10);
    }
    if (sessionStorage.getItem('roles.limit')) {
      this.limit = parseInt(sessionStorage.getItem('roles.limit'), 10);
    }
    // if (sessionStorage.getItem('roles.searchFilter')) {
    //   this.searchFilter = sessionStorage.getItem('roles.searchFilter');
    // }
    this.reload();
  },
  computed: {
    isEmpty() {
      return this.roles.length === 0;
    },
  },
  methods: {
    async reload() {
      this.loading = true;
      const response = await ApiPermissionService.getRoleList({
        filter: {
          search: this.searchFilter
        },
        page: this.page,
        limit: this.limit,
      });
      this.loading = false
      this.roles = response.items ?? [];
      this.pagination = {
        total: response.total,
        itemsPerPage: response.itemsPerPage,
        lastPage: response.lastPage,
      };
    },
    confirmDelete(role) {
      return ConfirmModal.show({
        title: 'Удаление роли',
        message: `Вы уверены, что хотите удалить роль "<b>${role.name}</b>"? Данная роль будет удалена для всех пользователей`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await ApiPermissionService.deleteRole(role.id);
          this.reload();
          ConfirmModal.hide()
        },
      })
    },
    searchFilterChange() {
      sessionStorage.setItem('roles.searchFilter', this.searchFilter);
      this.page = 1;
      this.debounce();
    },
    searchFilterClear() {
      this.page = 1;
      this.searchFilter = null;
      sessionStorage.removeItem('roles.searchFilter');
      this.debounce();
    },
  },
  watch: {
    page: function () {
      sessionStorage.setItem('roles.page', this.page);
      this.debounce();
    },
    limit: function () {
      sessionStorage.setItem('roles.limit', this.limit);
      this.debounce();
    },
  }
};
</script>

