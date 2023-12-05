<template>
  <div class="content">
    <div class="page-head-card full-width__outer bg-mint ">
      <div class="full-width__inner">

        <div class="profile-dashboard">
          <div class="profile-dashboard-content">
            <div class="profile-dashboard-card">
              <h1 class="profile-dashboard-title">
                Список агентов
              </h1>
            </div>
          </div>
          <div>
            <router-link
                v-if=" $store.getters['user/hasPermission'](['agents.create'])"
                :to="{name:'agents-create'}"
                class="btn _outline-secondary _md_padding _hide_md_text"
            >
              <svg-user-plus class="_icon mr-2"/>
              Создать агента
            </router-link>
          </div>


        </div>

      </div>
    </div>
    <div class="content-wrapper">
      <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12">

<!--          <widgets
              :statistics="statistics"
              :pagination="pagination"
          />-->
          <div class="flex mt-6 justify-end gap-2">
            <button
                @click="$refs.settingColumns.show()"
                v-tooltip="'Настроить список агентов'"
                class="btn _outline-light _sm _hide_sm_text"
            >
              <svg-grid class="lucide w-4 h-4 mr-0 sm:mr-2"/>
              <span class="hidden sm:block">
                Выбрать поля
              </span>
            </button>
            <div
                @click="openFilter"
                class=" btn _outline-light btn-sm filter-open-button ms-2"
                :class="{'__open':showFilter}"
            >
              <svg-filter/>
            </div>
          </div>
          <columns-settings
              ref="settingColumns"
              v-model="columns"
              @change="changeColumnsSettingsModal"
          />

          <div
              :class="{__hide_filter:!showFilter}"
              class="row filter-block"
          >
            <div class="col-12">
              <agent-filter-block :filter="filter"/>
            </div>
          </div>
          <div class="intro-y overflow-x-auto lg:overflow-visible mt-4">
            <table v-if="!loading" class="table table-report table-agents max-md:table-adaptive sm:mt-2">
              <thead>
              <tr>

                <th v-if="isShowColumn('shortName')">Агент</th>
                <th v-if="isShowColumn('contacts')">Данные</th>
                <th v-if="isShowColumn('createdAt')">Зарегистрирован</th>
                <th v-if="isShowColumn('status')">Статус</th>
                <th v-if="isShowColumn('active')" @click="sortByKey('bids.active')">
                  <div class="flex">
                    Активность
                    <svg-sort
                        :class="{_sort_not_active : sort.order_by !== 'agent.active'}"
                        :sort="getSortDirection('agent.active')"
                    />
                  </div>
                </th>
                <th v-if="isShowColumn('released')" @click="sortByKey('extended_bids.released')">
                  <div class="flex">
                    Выдача
                    <svg-sort
                        :class="{_sort_not_active : sort.order_by !== 'agent.released'}"
                        :sort="getSortDirection('agent.released')"
                    />
                  </div>
                </th>
                <th></th>
              </tr>
              </thead>
              <tbody>
              <tr
                  v-for="agent in items"
                  :key="agent.id"
              >
                <td v-if="isShowColumn('shortName')" class="nowrap" data-col-name="agent">
                  <div class="truncate">
                    <router-link
                        :to="getRouteNameForAgent(agent)"
                        class="agent-page-link"
                    >
                      {{ agent.shortName || agent.fullName }}
                    </router-link>
                    <div v-if="agent.inn" class='nowrap flex md:inline-flex md:ml-2 items-center text-gray-500 text-sm'>
                      ИНН {{ agent.inn }}
                      <span @click.prevent class="text-gray-500 ml-2 hidden sm:block pt-1">
                          <svg-clipboard
                              v-tooltip="{content:'Скопировать ИНН'}"
                              v-clipboard="() => agent.inn"
                              v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
                              height="20"
                          />
                        </span>
                    </div>
                  </div>
                  <div class="text-slate-600 text-xs">
                    <router-link
                        :to="getRouteNameForAgent(agent)"
                        class="agent-page-link"
                    >
                      {{ agent.fio | shortFioFormat }}
                    </router-link>
                  </div>
                  <div class="text-slate-600 text-xs border-t pt-2 mt-2">
                    Куратор:
                    <template v-if="agent.curatorFio">
                      {{ agent.curatorFio | shortFioFormat }}
                    </template>
                    <template v-else>
                      -
                    </template>
                  </div>
                </td>
                <td
                    v-if="isShowColumn('contacts')"
                    class="nowrap"
                    data-col-name="contacts"
                >
                  <div class="flex items-center text-sm clipboard-block">
                    <svg-mail class="lucide w-4 h-4 mr-2"/>
                    <a :href="'mailto:'+agent.email" class="text-inherit">
                      {{ agent.email }}
                    </a>
                    <svg-clipboard
                        v-if="agent.email"
                        v-tooltip="{content:'Скопировать'}"
                        v-clipboard="() => agent.email"
                        v-clipboard:success="()=>{$toast.success('Email скопирован')}"
                        class="lucide w-4 h-4 ml-2 clipboard-icon"
                    />
                  </div>
                  <div @click.prevent="" class="mt-2 flex items-center text-sm clipboard-block">
                    <a :href="'tel:'+agent.phone" class="text-inherit">
                      <svg-phone class="lucide w-4 h-4 mr-2"/>
                      {{ agent.phone | phoneFormat }}
                      <svg-clipboard
                          v-if="agent.phone"
                          v-tooltip="{content:'Скопировать'}"
                          v-clipboard="() => agent.phone"
                          v-clipboard:success="()=>{$toast.success('Номер телефона скопирован')}"
                          class="lucide w-4 h-4 ml-2 clipboard-icon"
                      />
                    </a>
                  </div>
                  <div
                      :class="{'bg-primary rounded p-2':upcomingBirthday(agent.birthDate)}"
                      class="mt-2 flex items-center text-sm w-max"
                  >
                    <svg-cake class="lucide w-4 h-4 mr-2"/>
                    {{ agent.birthDate | dateFormat }}
                  </div>
                </td>
                <td v-if="isShowColumn('createdAt')" data-col-name="createdAt">
                  {{ agent.createdAt | dateFormat }}
                </td>
                <td v-if="isShowColumn('status')" data-col-name="status">
                  {{ statusesTitle(agent.status) }}
                </td>
                <td v-if="isShowColumn('active')" data-col-name="active">
                  {{ agent.active | dateFormat }}
                </td>
                <td v-if="isShowColumn('released')" data-col-name="released">
                  {{ agent.released | dateFormat }}
                </td>
                <td
                    @click.prevent=""
                    data-col-name="actions"
                >
                  <v-dropdown>
                    <button class="btn btn-sm _outline-light p-2">
                      <svg-more-vertical class="lucide w-5 h-5 text-slate-500"/>
                    </button>
                    <template #popper>
                      <div class="dropdown-menu">
                        <div class="dropdown-content">
                          <template v-if="$store.getters['user/hasPermission'](['agents.update'])">
                            <div
                                v-if="!agent.blocked"
                                @click.prevent="toggleBlocked(agent)"
                                class="dropdown-item"
                            >
                              <svg-user-x height="18" width="18" class="_icon mr-2"/>
                              Заблокировать
                            </div>
                            <div
                                v-if="agent.blocked"
                                @click.prevent="toggleBlocked(agent)"
                                class="dropdown-item"
                            >
                              <svg-user-plus height="18" width="18" class="_icon mr-2"/>
                              Разблокировать
                            </div>
                          </template>

                          <div
                              v-if="$store.getters['user/hasPermission']('users.auth')"
                              @click.prevent="getUserToken(agent)"
                              class="dropdown-item"
                          >
                            <svg-clipboard height="18" width="18" class="_icon mr-2"/>
                            Ссылка на вход
                          </div>

                          <div
                              v-if="$store.getters['user/hasPermission']('agents.delete')"
                              @click.prevent="deleteAgent(agent)"
                              class="dropdown-item text-danger"
                          >
                            <svg-x-circle height="18" width="18" class="_icon mr-2"/>
                            Удалить
                          </div>
                        </div>
                      </div>

                    </template>
                  </v-dropdown>
                </td>
              </tr>
              </tbody>
            </table>
            <line-loader v-if="lazyLoading || loading"/>
            <template v-if="!loading && items.length === 0">
              <yo-table-result-not-found/>
            </template>
            <div
                v-if="items.length !== 0"
                class="flex flex-col sm:flex-row justify-space-between "
            >
              <div
                  @click="lazyLoad"
                  class="btn another-load"
                  :disabled="page === pagination.lastPage"
              >
                Показать еще
              </div>
              <yo-pagination
                  v-model="page"
                  :pageCount="pagination.lastPage"
              />
              <a
                  v-if="$store.getters['user/hasPermission']('agents.export-list')"
                  :href="$server.downloadUrl('/agents/format/excel?'+ stringifyFilter)"
                  target="_blank"
                  class="text-inherit"
              >
                Выгрузить в Excel
              </a>
              <yo-number-items-per-page
                  v-model="itemsPerPage"
              />
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script>
import _ from 'lodash';
import ApiAgentService from "@/js/api/AgentService";
import { phoneFilter, shortFio } from "@app/util/filters";
import { parseISO, format, differenceInDays } from 'date-fns'
import { ru } from 'date-fns/locale';
import AgentStatusesEnum from "@/js/api/Enums/AgentStatusesEnum";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

import SvgUserX from "@app/components/svg/SvgUserX.vue";
import SvgUserPlus from "@app/components/svg/SvgUserPlus.vue";
import SvgClipboard from "@app/components/svg/SvgClipboard.vue";
import SvgSort from "@app/components/svg/SvgSort.vue";
import SvgFilter from "@app/components/svg/SvgFilter.vue";
import SvgGrid from "@app/components/svg/SvgGrid.vue";
import SvgMoreVertical from "@app/components/svg/SvgMoreVertical.vue";
import SvgXCircle from "@app/components/svg/SvgXCircle.vue";
import SvgPhone from "@app/components/svg/SvgPhone.vue";
import SvgMail from "@app/components/svg/SvgMail.vue";
import SvgCake from "@app/components/svg/SvgCake.vue";

import AgentFilterBlock from "./AgentFilterBlock.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";

import tableFilterMixin from "@app/mixins/table-filter";
import ColumnsSettings from "./ColumnsSettings.vue";
import Widgets from "./Widgets.vue";
import qs from "qs";

export default {
  name: 'Index',
  mixins: [tableFilterMixin],
  components: {
    Widgets,
    SvgCake,
    SvgMail,
    SvgPhone,


    SvgXCircle,
    SvgMoreVertical,
    SvgGrid,
    ColumnsSettings,
    SvgFilter,
    YoNumberItemsPerPage,
    SvgSort,
    SvgClipboard,
    YoTableResultNotFound,
    YoPagination,
    SvgUserPlus,
    SvgUserX,
    LineLoader,
    AgentFilterBlock
  },
  data() {
    return {
      filter: {
        status: null,
        email: null,
        id: null,
        name: null,
        fio: null,
        inn: null,
        curator: null,
        hideBlock: true,
        statuses: [],
        activities: [],
        noCurator: false,
        premium: false,
        myAgents: false,
        tags: [],
      },
      showFilter: true,
      statistics: {
        NEW: 0,
        WAITING: 0,
        ACTIVE: 0,
      },
      lazyLoading: true,
      cacheName: 'agents-list',
      defaultColumns: {
        agentId: {
          show: true,
          title: 'Id',
          canHide: false,
        },
        shortName: {
          show: true,
          title: 'Контакты',
        },
        createdAt: {
          show: true,
          title: 'Зарегистрирован',
        },
        status: {
          show: true,
          title: 'Статус',
        },
        contacts: {
          show: true,
          title: 'Контакты',
        },
        active: {
          show: true,
          title: 'Активность',
        },
        released: {
          show: true,
          title: 'Последняя выдача',
        },
        birthDate: {
          show: true,
          title: 'Дата рождения',
        },
      },
      columns: {},
    }
  },
  filters: {
    phoneFormat(v) {
      return phoneFilter(v)
    },
    shortFioFormat(v) {
      return shortFio(v)
    },
    dateFormat(v) {
      if (!v) return '-';
      return format(parseISO(v), 'dd.MM.yyyy');
    },
    dayMonthFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'd LLL', {locale: ru})
    },
  },
  async created() {
    this.filterConfiguration = true;
    this.blockWatcher = true;
    this.$set(this, 'columns', this.defaultColumns)
    if (localStorage.getItem('Agents.columns')) {
      const columns = JSON.parse(localStorage.getItem('Agents.columns'));
      Object.keys(this.columns).forEach((key) => {
        if (columns[key] && this.columns[key].canHide !== false) {
          this.columns[key].show = columns[key].show;
        }
      });
    }
    const localFilter = JSON.parse(localStorage.getItem(this.cacheName + '.filter'));

    const localSort = JSON.parse(localStorage.getItem(this.cacheName + '.sort'));
    const localItemsPerPage = localStorage.getItem(this.cacheName + '.itemsPerPage');
    this.filter.status = localFilter?.status || this.filter.status;
    this.filter.activity = localFilter?.activity || this.filter.activity;

    this.filter.email = localFilter?.email || this.filter.email;
    this.filter.id = localFilter?.id || this.filter.id;
    this.filter.name = localFilter?.name || this.filter.name;
    this.filter.fio = localFilter?.fio || this.filter.fio;
    this.filter.inn = localFilter?.inn || this.filter.inn;
    this.filter.hideBlock = localFilter?.hideBlock !== undefined ? localFilter.hideBlock : this.filter.hideBlock;
    this.filter.statuses = localFilter?.statuses || this.filter.statuses;
    this.filter.tags = localFilter?.tags || this.filter.tags;
    this.filter.noCurator = localFilter?.noCurator || this.filter.noCurator;
    this.filter.curator = localFilter?.curator || this.filter.curator;
    this.filter.premium = localFilter?.premium || this.filter.premium;
    this.sort = localSort ? {...localSort} : {...this.defaultSort};

    this.itemsPerPage = localItemsPerPage ? localItemsPerPage : this.defaultItemsPerPage;
    this.synchronizeQueryFilter();

    await this.loadItems()
    this.loadStatistic()
    this.blockWatcher = false;
    this.filterConfiguration = false;
  },
  computed: {
    stringifyFilter() {
      return qs.stringify({filter: this.filter});
    },
  },
  methods: {

    /**
     * Отображать ли колонку
     *
     * @param name
     */
    isShowColumn(name) {
      if (this.columns[name] === undefined) {
        this.columns[name] = {
          title: this.defaultColumns[name],
          show: false,
        };
        localStorage.setItem('Agents.columns', JSON.stringify(this.columns));
        return false;
      }
      return this.columns[name].show === true;
    },

    /**
     * Обновить данные
     */
    changeColumnsSettingsModal() {
      localStorage.setItem('Agents.columns', JSON.stringify(this.columns));
    },

    async loadStatistic() {
      this.statistics = await ApiAgentService.getStatistics({filter: this.filter});
    },

    resetPageAndLoadItems() {
      if (!this.blockWatcher && !this.filterConfiguration) {
        this.page = 1;
        this.loadItems();
      }
    },

    async loadItems() {
      this.loading = true;
      localStorage.setItem(this.cacheName + '.filter', JSON.stringify(this.filter));
      localStorage.setItem(this.cacheName + '.itemsPerPage', this.itemsPerPage);
      await ApiAgentService.getList({
        page: this.page,
        itemsPerPage: this.itemsPerPage,
        filter: this.filter,
        sort: this.sort,
      }).then(result => {
        if (!this.lazyLoading) {
          this.items = result.items;
        } else {
          this.items.push(...result.items)
        }

        this.pagination = {
          total: result.total,
          itemsPerPage: result.itemsPerPage,
          lastPage: result.lastPage,
        };
        this.loadStatistic();
      }).finally(() => {
        this.loading = false;
        this.lazyLoading = false;
        this.$loader.hide();
      })
    },

    /**
     * Вывести наименование статуса
     */
    statusesTitle(statusId) {
      const status = Object.values(AgentStatusesEnum).find(item => item.id === parseInt(statusId, 10));
      return status === undefined ? 'Не определен' : status.title;
    },

    async toggleBlocked(agent) {
      const result = await ApiAgentService.toggleAgentBlocked(agent.id)
      if (result) {
        agent.blocked = !agent.blocked;
        if (agent.blocked) {
          this.$toast.warning(agent.shortName + ' заблокирован');
        } else {
          this.$toast.success(agent.shortName + ' разблокирован');
        }
      } else {
        this.$toast.error('Не удалось заблокировать');
      }
      await this.loadStatistic();
    },

    async getUserToken(agent) {
      const data = await ApiAgentService.getAgentToken(agent.id)
      if (data) {
        this.$clipboard(window.location.origin + '/auth/token/' + data.hash)
        this.$toast.success('Ссылка скопирована!')
      }
    },

    deleteAgent(agent) {
      ApiAgentService.delete(agent.id)
          .then(() => {
            this.$toast.warning(agent.shortName + ' удален');
            this.loadItems();
          })
    },

    openFilter() {
      this.showFilter = !this.showFilter
    },
    async lazyLoad() {
      if (this.page >= this.pagination.lastPage) return;
      this.lazyLoading = true;
      this.page++;
    },
    upcomingBirthday(birthDate) {
      if (birthDate) {
        let now = new Date();
        let birthDay = parseISO(birthDate);
        birthDay.setFullYear(now.getFullYear());
        let diff = differenceInDays(birthDay, now);
        return diff >= 0 && diff < 10;
      }
      return false;
    },
    getRouteNameForAgent(agent) {
      return {name: 'agents-view-analytics', params: {id: agent.id}};
    }
  },
  watch: {
    'filter.inn'() {
      this.delayedSearchResult()
    },
    'filter.id'() {
      this.delayedSearchResult()
    },
    'filter.name'() {
      this.delayedSearchResult()
    },
    'filter.fio'() {
      this.delayedSearchResult()
    },
    'filter.email'() {
      this.delayedSearchResult()
    },
    'filter.curator'() {
      this.delayedSearchResult()
    },
    'filter.status'() {
      this.resetPageAndLoadItems();
    },
    'filter.activities'() {
      this.resetPageAndLoadItems();
    },
    'filter.hideBlock'() {
      this.resetPageAndLoadItems();
    },
    'filter.noCurator'() {
      this.resetPageAndLoadItems();
    },
    'filter.activeAgentDateStart'() {
      this.resetPageAndLoadItems();
    },
    'filter.activeAgentDateEnd'() {
      this.resetPageAndLoadItems();
    },
    'filter.releasedAgentDateStart'() {
      this.resetPageAndLoadItems();
    },
    'filter.releasedAgentDateEnd'() {
      this.resetPageAndLoadItems();
    },
    'filter.statuses'() {
      this.resetPageAndLoadItems();
    },
    'filter.tags'() {
      this.resetPageAndLoadItems();
    },
    'filter.myAgents'() {
      this.resetPageAndLoadItems();
    },
    'filter.premium'() {
      this.resetPageAndLoadItems();
    },
  }
};
</script>

<style lang="scss" scoped>
@import "style";

.profile-dashboard {
  position: relative;
  padding-bottom: 32px;
  display: flex;
  justify-content: space-between;
}

.profile-dashboard-content {
  position: relative;
  z-index: 1;
  width: 550px;
}

@media (min-width: 736px) and (max-width: 1359.98px) {
  .profile-dashboard-content {
    width: 415px;
  }
}

.profile-dashboard-card {
  margin-top: 4px;
  margin-bottom: 24px;
  display: flex;
  flex-direction: column;
}

@media (max-width: 735.98px) {
  .profile-dashboard-content {
    width: 100%;
  }
}

.profile-dashboard-link {
  display: inline-flex;
  align-items: center;
  padding: 0px;
  cursor: pointer;
  outline: none;
  text-decoration: none;
  color: rgb(38, 38, 38);
  background-color: transparent;
  max-width: 100%;
  margin: 16px 16px 8px 0px;

  &__title {
    text-align: left;
    font-weight: 400;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
    color: rgb(38, 38, 38);
    margin: 0px;
    padding: 0px;
    color: rgb(38, 38, 38);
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

.profile-dashboard-title {
  text-align: left;
  margin: 0px;
  padding: 0px;
  font-weight: 600;
  color: rgb(38, 38, 38);
  font-size: 34px;
  line-height: 40px;
  letter-spacing: -0.3px;
}

.profile-dashboard-description {
  margin-top: 12px;
}
</style>
