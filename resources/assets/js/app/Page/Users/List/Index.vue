<template>
  <div class="content">

    <div class="content-wrapper">
      <div class="content-head">
        <div class="content-head_actions">
          <router-link
            v-if=" $store.getters['user/hasPermission'](['users.create'])"
            :to="{name:'employees-create'}"
            class="btn _outline-secondary _md_padding _hide_md_text"
          >
            <svg-user-plus class="_icon"/>
            Администратор
          </router-link>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <user-filter-block
            :filter="filter"
            :roles="roles"
          />
        </div>
      </div>
      <div>
        <table class="table table-report max-md:table-adaptive table-users">
          <thead>
          <tr>
            <th>ФИО</th>
            <th
              v-if="$store.getters['user/hasPermission']('users.role-read')"
            >
              Роль
            </th>
            <th>Контакты</th>
            <th>Зарегистрирован</th>
            <th></th>
          </tr>
          </thead>
          <tbody>
          <tr
            v-for="user in items"
            :key="user.email"
          >
            <td data-col-name="fio">
              <div>
                {{ user.fio }}
              </div>
              <div class="tag tag-sm bg-primary">
                {{ getUserTypeName(user.type) }}
              </div>
            </td>
            <td v-if="$store.getters['user/hasPermission']('users.role-read')" data-col-name="role">
              <template v-if="user.roles">
                <div v-if="user.roles.length > 0" class="tag-list">
                  <div v-for="role in user.roles" :key="'user-'+user.id +'-' + role.id" class="tag tag-sm bg-primary">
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
                <svg-mail class="lucide w-4 h-4 mr-2"/>
                <a :href="'mailto:'+user.email" class="text-inherit">
                  {{ user.email }}
                </a>
                <svg-clipboard
                  v-tooltip="{content:'Скопировать'}"
                  v-clipboard="() => user.email"
                  v-clipboard:success="()=>{$toast.success('Email скопирован')}"
                  height="20"
                  class="lucide w-4 h-4 ml-2 clipboard-icon"
                />
              </div>
              <div @click.prevent="" class="mt-2 flex items-center text-sm clipboard-block">
                <a :href="'tel:'+user.phone" class="text-inherit">
                  <svg-phone class="lucide w-4 h-4 mr-2"/>
                  {{ user.phone | phoneFormat }}
                  <svg-clipboard
                    v-if="user.phone"
                    v-tooltip="{content:'Скопировать'}"
                    v-clipboard="() => user.phone"
                    v-clipboard:success="()=>{$toast.success('Номер телефона скопирован')}"
                    class="lucide w-4 h-4 ml-2 clipboard-icon"
                  />
                </a>
              </div>
            </td>
            <td data-col-name="createdAt">
              {{ user.createdAt | dateFormat }}
            </td>
            <td>
              <div class="flex items-center">
                <router-link
                  :to="{name:'employees-view-profile', params:{id:user.id}}"
                  class="btn btn-outline-primary "
                >
                  Открыть
                </router-link>

                <div
                  @click.prevent=""
                  class="ml-4"
                >
                  <v-dropdown ref="bidSync" popover-class="popover-list" :blur="false">
                    <svg-more-vertical class="_icon cursor-pointer"/>
                    <template #popper>
                      <div class="dropdown-menu">
                        <ul class="dropdown-content">

                          <li>
                            <template v-if=" $store.getters['user/hasPermission'](['users.update'])">
                              <button
                                v-if="!user.blocked"
                                @click.prevent="toggleBlocked(user)"
                                class="btn btn-outline-danger  w-full  btn-sm"
                              >
                                <svg-user-x class="lucide w-4 h-4 mr-2"/>
                                Заблокировать
                              </button>
                              <button
                                v-if="user.blocked"
                                @click.prevent="toggleBlocked(user)"
                                class="btn btn-outline-primary w-full btn-sm"
                              >
                                <svg-user-plus class="lucide w-4 h-4 mr-2"/>
                                Разблокировать
                              </button>
                            </template>
                          </li>
                        </ul>
                      </div>
                    </template>
                  </v-dropdown>
                </div>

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
import { phoneFilter } from "@app/util/filters";
import { parseISO, format } from 'date-fns'
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import SvgUserX from "@app/components/svg/SvgUserX.vue";
import SvgUserPlus from "@app/components/svg/SvgUserPlus.vue";
import UserFilterBlock from "./UserFilterBlock.vue";
import ApiUserService from "@/js/api/UserService";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import SvgClipboard from "@app/components/svg/SvgClipboard.vue";
import tableFilterMixin from "@app/mixins/table-filter";
import ApiPermissionService from "@/js/api/PermissionService";
import Server from "@app/util/Server";
import qs from "qs";
import SvgMail from "@app/components/svg/SvgMail.vue";
import SvgPhone from "@app/components/svg/SvgPhone.vue";
import SvgUser from "@app/components/svg/SvgUser.vue";
import SvgMoreVertical from "@app/components/svg/SvgMoreVertical.vue";
import SvgCalendar from "@app/components/svg/SvgCalendar.vue";

export default {
  name: 'Index',
  components: {
    SvgCalendar, SvgMoreVertical, SvgUser,
    SvgPhone,
    SvgMail,
    SvgClipboard, YoPagination, YoTableResultNotFound, UserFilterBlock, SvgUserPlus, SvgUserX, LineLoader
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
    /*const localFilter = JSON.parse(localStorage.getItem(this.cacheName + '.filter'));
    const localSort = JSON.parse(localStorage.getItem(this.cacheName + '.sort'));

    this.filter.email = localFilter?.email || this.filter.email;
    this.filter.name = localFilter?.name || this.filter.name;
    this.filter.hideBlock = localFilter?.hideBlock || this.filter.hideBlock;
    this.filter.roles = localFilter?.roles || this.filter.roles;
    this.filter.types = localFilter?.types || this.filter.types;

    this.sort = localSort ? {...localSort} : {...this.defaultSort};

    this.synchronizeQueryFilter();*/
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
          this.$toast.warning(user.fio + ' заблокирован');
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
      return Object.values(UserTypeEnum).find(item => item.key === slug).title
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

