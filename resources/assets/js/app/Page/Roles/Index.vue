<template>
  <div class="content">
    <div class="flex justify-space-between">
      <div>
        <h1 class="inline-block vertical-align-middle">Роли</h1>
      </div>
      <div class="text-right">
        <i class="pi pi-user-plus mr-2"/>
        Роль
      </div>
    </div>
    <div class="py-4 pr-2 mt-6">
      <div class="row">
        <div class="col-12">
          <div class="flex justify-space-between items-center">
            <input
              @input="searchFilterChange"
              v-model="searchFilter"
              class="form-control w-full box _md_small mr-2"
              type="text"
              autocomplete="off"
              placeholder="Поиск по наименованию роли"
            >
            <yo-button
              @click="searchFilterClear"
              class="btn btn-sm mr-4"
              label="Очистить"
              :disabled="!searchFilter"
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
                  <div class="flex items-center justify-end">
                    <!--                    <router-link :to="{name:'users-view-profile', params:{id:user.id}}" class="btn btn-outline-primary ">-->
                    <!--                      Редактировать-->
                    <!--                    </router-link>-->
                    <button class="btn ml-1 btn-outline-secondary">
                      Изменить
                    </button>
                    <button class="btn ml-1 btn-outline-secondary">
                      Удалить
                    </button>
                  </div>
                </td>
              </tr>
              </tbody>
            </table>
          </template>
          <div v-else class="alert alert-secondary mt-4" v-else>
            Не найдено ни одной роли для заданных параметров фильтрации. Вы можете
            <yo-button
              @click="searchFilterClear"
              class="btn btn-sm mx-2"
              label="очистить фильтр"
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

export default {
  name: 'Index',
  data() {
    return {
      loading: false,
      roles: [],
      searchFilter: null,
      debounce: _.debounce(this.reload, 300, {trailing: true}),
    }
  },
  components: {
    LineLoader
  },
  mounted() {
    if (localStorage.getItem('roles.searchFilter')) {
      this.searchFilter = localStorage.getItem('roles.searchFilter');
    }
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
      this.roles = await ApiPermissionService.getRoleList({
        filter: {
          search: this.searchFilter
        }
      }) ?? [];
      this.loading = false
    },
    searchFilterChange() {
      localStorage.setItem('roles.searchFilter', this.searchFilter);
      this.debounce();
    },
    searchFilterClear() {
      this.searchFilter = null;
      localStorage.removeItem('roles.searchFilter');
      this.reload();
    },
  },
};
</script>

