<template>
  <div class="content">
    <div class="flex justify-space-between">
      <div>
        <h1 class="inline-block vertical-align-middle">Пользователи</h1>
      </div>
      <div class="text-right">
        <router-link v-if=" $store.getters['user/hasPermission'](['users.create'])" :to="{name:'user-create'}" class="btn _outline-secondary _md_padding _hide_md_text">
          <i class="pi pi-user-plus mr-2" />
          Пользователь
        </router-link>
      </div>
    </div>
    <div class="py-4 pr-2 mt-6">
      <div class="row">
        <div class="col-12">
          <user-filter-block :filter="filter" :roles="roles"/>
        </div>
      </div>
      <div>
        <table class="table table-report max-md:table-adaptive table-users text-sm">
          <thead>
          <tr>
            <th>ФИО</th>
            <th>Подразделение</th>
            <th v-if="$store.getters['user/hasPermission']('users.role-read')">
              Роль
            </th>
            <th>Email</th>
            <th>Зарегистрирован</th>
            <th></th>
          </tr>
          </thead>
          <tbody>
          <tr v-for="user in items" :key="user.email">
            <td data-col-name="fio">
              <div>{{ user.fio }}</div>
              <div class="tag tag-sm bg-primary mt-1">
                {{ getUserTypeName(user.type) }}
              </div>
            </td>
            <td>
              <div>{{ user.departmentTitle }}</div>
            </td>
            <td v-if="$store.getters['user/hasPermission']('users.role-read')" data-col-name="role">
              <template v-if="user.roles">
                <div v-if="user.roles.length > 0" class="tag-list">
                  <div v-for="role in user.roles" :key="'user-'+user.id +'-' + role.id"
                       class="tag tag-sm bg-primary mt-1">
                    {{ getRoleTitle(role.id) }}
                  </div>
                </div>
              </template>
              <template v-else>
                -
              </template>
            </td>
            <td @click.prevent data-col-name="contacts" class="nowrap">
              <div class="flex items-center clipboard-block text-sm text-gray-700">
                <i class="pi pi-envelope mr-2" />
                <a :href="'mailto:'+user.email" class="text-inherit mr-2">
                  {{ user.email }}
                </a>
                <i
                  class="pi pi-copy text-gray-400 cursor-pointer"
                  v-tooltip="{content:'Скопировать'}"
                  v-clipboard="() => user.email"
                  v-clipboard:success="()=>{$toast.success('Email скопирован')}"
                />
              </div>
              <div @click.prevent="" class="mt-2 flex items-center text-sm clipboard-block">
                <a v-if="user.phone" :href="'tel:'+user.phone" class="text-inherit">
                  <i class="pi pi-phone mr-2" />
                  {{ user.phone | phoneFormat }}
                  <i
                    class="pi pi-copy text-gray-400 cursor-pointer ml-2"
                    v-if="user.phone"
                    v-tooltip="{content:'Скопировать'}"
                    v-clipboard="() => user.phone"
                    v-clipboard:success="()=>{$toast.success('Номер телефона скопирован')}"
                  />
                </a>
              </div>
            </td>
            <td data-col-name="createdAt">
              {{ user.createdAt | dateFormat }}
            </td>
            <td>
              <div class="flex items-center">
                <router-link :to="{name:'users-view-profile', params:{id:user.id}}" class="btn btn-outline-primary ">
                  Открыть
                </router-link>
                <button @click="toggleBlocked(user)" class="btn ml-1 btn-outline-secondary">
                  {{ user.blocked ? 'Разблокировать' : 'Заблокировать' }}
                </button>
              </div>
            </td>
          </tr>
          </tbody>
        </table>
        <template v-if="loading">
          <line-loader/>
        </template>
        <template v-if="!loading && items.length === 0">
          <yo-table-result-not-found/>
        </template>
      </div>
      <yo-pagination
        v-if="items.length !== 0"
        v-model="page"
        :pageCount="pagination.lastPage"
      />
    </div>
  </div>
</template>

<script>
import {phoneFilter} from "@app/util/filters";
import {format, parseISO} from 'date-fns'
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import UserFilterBlock from "./UserFilterBlock.vue";
import ApiUserService from "@/js/api/UserService";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import tableFilterMixin from "@app/mixins/table-filter";
import ApiPermissionService from "@/js/api/PermissionService";
import ViewStyle from "@app/components/_ui/ViewStyle/ViewStyle.vue";

export default {
  name: 'Index',
  components: {
    ViewStyle,
    YoPagination, YoTableResultNotFound, UserFilterBlock, LineLoader
  },
  mixins: [tableFilterMixin],
  data() {
    return {
      filter: {
        email: null,
        name: null,
        hideBlock: false,
        roles: [],
        types: [],
      },
      cacheName: 'users-list',
      roles: []
    }
  },
  filters: {
    phoneFormat(v) {
      return phoneFilter(v)
    },
    dateFormat(v) {
      if (!v) return ''
      return format(parseISO(v), 'dd.MM.yyyy HH:mm');
    },
  },
  async created() {
    this.blockWatcher = true;
    this.loadRoleList();
    await this.loadItems()
    this.blockWatcher = false;
  },
  methods: {
    async loadItems() {
      this.$loader.show();
      localStorage.setItem(this.cacheName + '.filter', JSON.stringify(this.filter));

      const result = await ApiUserService.getList({
        page: this.page,
        itemsPerPage: this.itemsPerPage,
        filter: this.filter,
        sort: this.sort,
      })
      if (result) {
        this.items = result.items;
        this.pagination = {
          total: result.total,
          itemsPerPage: result.itemsPerPage,
          lastPage: result.lastPage,
        };
      }
      this.loading = false;
      this.$loader.hide();
    },

    async toggleBlocked(user) {
      const result = await ApiUserService.toggleBlocked(user.id)
      if (result) {
        user.blocked = !user.blocked;
        if (user.blocked) {
          this.$toast.success(user.fio + ' заблокирован');
        } else {
          this.$toast.success(user.fio + ' разблокирован');
        }
      } else {
        this.$toast.error('Не удалось заблокировать');
      }
    },
    async loadRoleList() {
      const data = await ApiPermissionService.getRoleList();
      if (data) {
        this.roles = data
      }
    },

    getUserTypeName(slug) {
      return Object.values(UserTypeEnum).find(item => item.key === slug)?.title || '-';
    },

    getRoleTitle(role) {
      return Object.values(this.roles).find(item => item.id === role)?.title || 'Не определена';
    },
  },

  watch: {
    itemsPerPage() {
      this.resetPageAndLoadItems();
    },
    page() {
      this.loadItems();
    },
    'filter.fio'() {
      this.delayedSearchResult()
    },
    'filter.email'() {
      this.delayedSearchResult()
    },
    'filter.hideBlock'() {
      this.resetPageAndLoadItems()
    },
    'filter.types'() {
      this.resetPageAndLoadItems()
    },
    'filter.roles'() {
      this.resetPageAndLoadItems()
    },
  }
};
</script>

