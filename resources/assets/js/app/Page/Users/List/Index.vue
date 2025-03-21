<template>
  <div class="content">
    <div class="flex justify-space-between">
      <div>
        <h1 class="inline-block vertical-align-middle">Пользователи</h1>
      </div>
      <div class="text-right">
        <router-link
          v-if="$store.getters['user/hasPermission'](['user.write'])"
          :to="{name:'user-create'}"
          class="btn _outline-secondary _md_padding _hide_md_text"
        >
          <i class="pi pi-user-plus mr-2"/>
          Пользователь
        </router-link>
      </div>
    </div>
    <div class="py-4 pr-2 mt-6">
      <div class="row">
        <div class="col-12">
          <user-filter-block
            ref="userFilterBlock"
            :departments="departments"
            :filter="filter"
            :roles="roles"
          />
        </div>
      </div>
      <div>
        <template v-if="loading">
          <line-loader/>
        </template>
        <table v-else-if="items.length !== 0" class="table table-report max-md:table-adaptive table-users text-sm">
          <thead>
          <tr>
            <th>ФИО</th>
            <th>Подразделение</th>
            <th>Должность</th>
            <th>Роль</th>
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
            <td>
              <div>{{ user.positionTitle }}</div>
            </td>
            <td data-col-name="role">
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
            <td class="nowrap" data-col-name="contacts" @click.prevent>
              <div class="flex items-center clipboard-block text-sm text-gray-700">
                <i class="pi pi-envelope mr-2"/>
                <a :href="'mailto:'+user.email" class="text-inherit mr-2">
                  {{ user.email }}
                </a>
                <i
                  v-clipboard="() => user.email"
                  v-clipboard:success="()=>{$toast.success('Email скопирован')}"
                  v-tooltip="{content:'Скопировать'}"
                  class="pi pi-copy text-gray-400 cursor-pointer"
                />
              </div>
              <div class="mt-2 flex items-center text-sm clipboard-block" @click.prevent="">
                <a v-if="user.phone" :href="'tel:'+user.phone" class="text-inherit">
                  <i class="pi pi-phone mr-2"/>
                  {{ user.phone | phoneFormat }}
                  <i
                    v-if="user.phone"
                    v-clipboard="() => user.phone"
                    v-clipboard:success="()=>{$toast.success('Номер телефона скопирован')}"
                    v-tooltip="{content:'Скопировать'}"
                    class="pi pi-copy text-gray-400 cursor-pointer ml-2"
                  />
                </a>
              </div>
            </td>
            <td data-col-name="createdAt">
              {{ user.createdAt | dateFormat }}
            </td>
            <td>
              <div class="flex items-center justify-end">
                <router-link :to="{name:'users-profile', params:{id:user.id}}" class="btn btn-outline-primary ">
                  Открыть
                </router-link>
                <button class="btn ml-1 btn-outline-secondary" @click="toggleBlocked(user)">
                  {{ user.blocked ? 'Разблокировать' : 'Заблокировать' }}
                </button>
                <button
                  v-if="$store.getters['user/hasPermission']('user.auth')"
                  class="btn ml-1 btn-outline-secondary"
                  @click.prevent="getUserToken(user.id)"
                >
                  <i class="pi pi-link" />
                </button>
              </div>
            </td>
          </tr>
          </tbody>
        </table>
        <div v-else class="alert alert-secondary mt-4">
          Не найдено ни одного пользователя для заданных параметров фильтрации. Вы можете
          <yo-button
            class="btn btn-sm mx-2"
            label="очистить фильтр"
            @click="clearFilter"
          />
        </div>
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
import {phoneFilter} from "@/js/api/filters/filters";
import {format, parseISO} from 'date-fns'
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import UserFilterBlock from "./UserFilterBlock.vue";
import ApiUserService from "@/js/api/UserService";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import tableFilterMixin from "@app/mixins/table-filter";
import ApiPermissionService from "@/js/api/PermissionService";
import ViewStyle from "@app/components/_ui/ViewStyle/ViewStyle.vue";
import ApiDepartmentService from "@/js/api/Directories/DepartmentService";

export default {
  name: 'Index',
  components: {
    ViewStyle,
    YoPagination,
    UserFilterBlock,
    LineLoader
  },
  mixins: [tableFilterMixin],
  data() {
    return {
      filter: {
        search: null,
        hideBlock: false,
        roles: [],
        types: [],
        departments: [],
      },
      roles: [],
      departments: [],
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
    if (localStorage.getItem('users.filter')) {
      this.filter = {
        ...this.filter,
        ...JSON.parse(localStorage.getItem('users.filter'))
      }
    }
    this.blockWatcher = true;
    this.loadRoleList();
    this.loadDepartments();
    await this.loadItems()
    this.blockWatcher = false;
  },
  methods: {
    async loadItems() {
      localStorage.setItem('users.filter', JSON.stringify(this.filter));
      this.$loader.show()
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
      this.$loader.hide()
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
      const response = await ApiPermissionService.getRoleList() ?? [];
      this.roles = response.items ?? [];
    },
    async loadDepartments() {
      this.departments = await ApiDepartmentService.getDepartments() ?? [];
    },
    getUserTypeName(slug) {
      return Object.values(UserTypeEnum).find(item => item.key === slug)?.title || '-';
    },
    getRoleTitle(role) {
      return Object.values(this.roles).find(item => item.id === role)?.name || 'Не определена';
    },
    clearFilter() {
      localStorage.removeItem('users.filter');
      this.$refs.userFilterBlock.clearFilter();
    },
    async getUserToken(userId) {
      ApiUserService.getUserToken(userId).then(response => {
        this.$clipboard(window.location.origin + '/auth/token/' + response.hash)
        this.$toast.success('Ссылка скопирована!')
      })
    },
  },

  watch: {
    itemsPerPage() {
      this.resetPageAndLoadItems();
    },
    page() {
      this.loadItems();
    },
    'filter.search'() {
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
    'filter.departments'() {
      this.resetPageAndLoadItems()
    },
  }
};
</script>

