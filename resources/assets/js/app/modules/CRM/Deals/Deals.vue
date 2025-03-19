<template>
  <div class="py-4 pr-2 mt-6">
    <table-management
      ref="dealsTableManagement"
      :columnsList="columnsList"
      :defaultColumnsList="columns"
      :disabled="loading"
      :filterList="filterList"
      class="mb-1"
      name="crm.deals"
      @columns="columnsChange"
      @filter="filterChange"
    />
    <div class="row form-group items-center my-4">
      <div class="col-6">
        <div class="flex justify-space-between items-center">
          <input
            v-model="searchFilter"
            :disabled="loading"
            autocomplete="off"
            class="form-control w-full box _md_small mr-2"
            placeholder="Быстрый поиск по наименованию сделки, компании, ИНН, КПП"
            type="text"
            @input="searchFilterChange"
          >
          <yo-button
            :disabled="loading || !searchFilter"
            class="btn btn-sm mr-4"
            label="Очистить"
            @click="searchFilterClear"
          />
        </div>
      </div>
      <div class="col-6">
        <div class="flex justify-end items-center">
          <yo-button
            :class="{'btn-primary':onlyMyDealsFilter}"
            :disabled="loading"
            class="btn btn-sm mr-4"
            label="Только мои сделки"
            @click="onlyMyDealsFilterChange"
          />
          <date-range
            v-model="createdAtFilter"
            :disabled="loading"
            format="DD.MM.YYYY"
            placeholder="дд.мм.гггг"
            @input="createdAtFilterChange"
          />
        </div>
      </div>
    </div>

    <template v-if="!loading">
      <template v-if="isEmpty">
        <div class="alert alert-secondary">
          Не найдено ни одной сделки для заданных параметров фильтрации. Вы можете
          <yo-button
            class="btn btn-sm mx-2"
            label="добавить новую сделку"
            @click="$emit('add')"
          />
          или
          <yo-button
            class="btn btn-sm mx-2"
            label="очистить фильтр"
            @click="clearFilter"
          />
        </div>
      </template>
      <template v-else>
        <div class="overflow-x-auto px-2">
          <table class="table table-report table-agents max-md:table-adaptive sm:mt-2">
            <thead>
            <tr>
              <th v-for="column in columns">
                {{ column.label }}
              </th>
              <th></th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(deal) in deals" class="cursor-pointer" @click="openDeal(deal)">
              <td v-for="column in columns">
                <span v-if="!!column.map" v-html="column.map(deal)"/>
                <span v-else></span>
              </td>
              <td>
                <div v-if="taskCount(deal)">
                  <div v-tooltip="taskTooltip(deal)" :class="taskStyle(deal)" class="badge badge-circle cursor-pointer">
                    {{ taskCount(deal) }}
                  </div>
                </div>
              </td>
            </tr>
            </tbody>
          </table>
        </div>
        <div class="flex flex-col sm:flex-row justify-space-between mb-2">
          <yo-pagination
            v-model="page"
            :pageCount="pagination.lastPage"
            class="intro-y"
            @input="pageChange"
          />
          <yo-number-items-per-page
            v-model="itemsPerPage"
            @input="perPageChange"
          />
        </div>
      </template>
    </template>
    <line-loader v-else/>
  </div>
</template>
<script>

import CrmService from "@/js/api/CRM/CrmService";
import ApiUserService from "@/js/api/UserService";
import {priceFilter} from "@/js/api/filters/filters";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import {mapGetters} from "vuex";
import TableManagement from "@app/components/_ui/TableManagement/TableManagement.vue";
import {DealClientType, DealProductType, DealSourceChannel, DealSourceType} from "@app/modules/CRM/Enum/EnumList";
import DateRange from "@app/components/_ui/DateRange.vue";
import moment from "moment";
import _ from "lodash";
import ApiDepartmentService from "@/js/api/Directories/DepartmentService";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import {getIntegerStorage} from "@app/util/helper";

export default {
  name: "Deals",
  components: {DateRange, TableManagement, LineLoader, YoPagination, YoNumberItemsPerPage},
  data() {
    return {
      DealClientType,
      deals: [],
      loading: true,
      states: [],
      filter: {},
      createdAtFilter: {
        from: null,
        to: null,
      },
      onlyMyDealsFilter: false,
      searchFilter: null,
      filterList: {
        states: {label: 'Статусы', value: 'states', type: 'multiselect', options: [],},
        states_not: {label: 'Все статусы, кроме', value: 'states_not', type: 'multiselect', options: [],},
        managers: {label: 'Менеджер', value: 'managers', type: 'multiselect', options: []},
        departments: {label: 'Отдел', value: 'departments', type: 'multiselect', options: []},
        client_types: {
          label: 'Тип клиента',
          value: 'client_types',
          type: 'multiselect',
          options: Object.values(DealClientType).map(item => {
            return {label: item.title, value: item.id};
          })
        },
        product_types: {
          label: 'Тип продукта',
          value: 'product_types',
          type: 'multiselect',
          options: Object.values(DealProductType).map(item => {
            return {label: item.title, value: item.id};
          })
        },
        source_types: {
          label: 'Источник',
          value: 'source_types',
          type: 'multiselect',
          options: Object.values(DealSourceType).map(item => {
            return {label: item.title, value: item.id};
          })
        },
        source_channels: {
          label: 'Канал источника',
          value: 'source_channels',
          type: 'multiselect',
          options: Object.values(DealSourceChannel).map(item => {
            return {label: item.title, value: item.id};
          })
        },
        budget_company_from: {label: 'Бюджет компании (руб.), от', value: 'budget_company_from', type: 'price'},
        budget_company_to: {label: 'Бюджет компании (руб.), до', value: 'budget_company_to', type: 'price'},
        title: {label: 'Наименование лида', value: 'title'},
        inn: {label: 'ИНН компании', value: 'inn'},
        ogrn: {label: 'ОГРН компании', value: 'ogrn'},
        company_name: {label: 'Наименование компании', value: 'company_name'},
        responsible: {label: 'Ответственный', value: 'responsible'},
        sum_from: {label: 'Сумма (руб.), от', value: 'sum_from', type: 'price'},
        sum_to: {label: 'Сумма (руб.), до', value: 'sum_to', type: 'price'},
        paid_for: {label: 'Сделка оплачена', value: 'paid_for', type: 'date-range'},
        task_closed_at: {label: 'Задача закрыта', value: 'task_closed_at', type: 'date-range'},
        task_created_at: {label: 'Задача создана', value: 'task_created_at', type: 'date-range'},
        task_author: {label: 'Менеджер по задаче', value: 'task_author', type: 'multiselect', options: []},
        task_responsible: {label: 'Исполнитель по задаче', value: 'task_responsible', type: 'multiselect', options: []},
        task_statuses: {label: 'Статусы задач', value: 'task_statuses', type: 'multiselect', options: Object.values(TaskStatus).map(item => {
          return {label: item.title, value: item.id};
        })},
        is_budget_paid_for: {label: 'Ананас оплачен', value: 'is_budget_paid_for', type: 'checkbox'},
      },
      columns: [
        {label: 'Наименование сделки', value: 'title', map: deal => deal.title},
        {label: 'ИНН организации', value: 'entityInn', map: deal => deal.company.entity.inn},
        {label: 'ОГРН организации', value: 'entityOgrn', map: deal => deal.company.entity.ogrn},
        {label: 'Ответственный по сделке', value: 'responsibleFio', map: deal => deal.responsibleUser.fio},
        {label: 'Статус', value: 'state', map: deal => {
            const state = this.states.find(s => s.id === deal.state);
            return '<div class="deal-state deal-state__'
              + (!!state ? state.color : 'blue') + '">'
              + (!!state ? state.title : deal.state)
              + '</div>';
          }
        }
      ],
      availableColumns: {
        title: {label: 'Наименование сделки', value: 'title', map: deal => deal.title},
        state: {
          label: 'Статус', value: 'state', map: deal => {
            const state = this.states.find(s => s.id === deal.state);
            return '<div class="deal-state deal-state__'
              + (!!state ? state.color : 'blue') + '">'
              + (!!state ? state.title : deal.state)
              + '</div>';
          }
        },
        createdAt: {
          label: 'Дата и время',
          value: 'createdAt',
          map: deal => moment(deal.createdAt).format('DD.MM.YYYY HH:mm:ss')
        },
        responsibleFio: {
          label: 'Ответственный по сделке',
          value: 'responsibleFio',
          map: deal => deal.responsibleUser.fio
        },
        responsibleEmail: {
          label: 'Email ответственного',
          value: 'responsibleEmail',
          map: deal => deal.responsibleUser.email
        },
        budgetCompany: {
          label: 'Бюджет на компанию',
          value: 'budgetCompany',
          map: deal => priceFilter(deal.budgetCompany)
        },
        clientType: {label: 'Тип клиента', value: 'clientType', map: deal => DealClientType[deal.clientType].title},
        execSum: {label: 'Сумма БГ', value: 'execSum', map: deal => priceFilter(deal.execSum)},
        creditSum: {label: 'Сумма кредита', value: 'creditSum', map: deal => priceFilter(deal.creditSum)},
        productType: {label: 'Вид БГ', value: 'productType', map: deal => DealProductType[deal.productType].title},
        sourceType: {label: 'Источник', value: 'sourceType', map: deal => DealSourceType[deal.sourceType].title},
        sourceChannel: {
          label: 'Канал источника',
          value: 'sourceChannel',
          map: deal => DealSourceChannel[deal.sourceChannel].title
        },
        managerFio: {label: 'Менеджер', value: 'managerFio', map: deal => deal.manager.fio},
        departmentTitle: {label: 'Отдел', value: 'departmentTitle', map: deal => deal.department.title},
        hasBeenInAnalytics: {
          label: 'Была в отделе аналитики',
          value: 'hasBeenInAnalytics',
          map: deal => deal.hasBeenInAnalytics ? 'Да' : 'Нет'
        },
        refusalReason: {label: 'Причина отказа', value: 'refusalReason', map: deal => deal.refusalReason},
        entityFullName: {
          label: 'Наименование организации',
          value: 'entityFullName',
          map: deal => deal.company.entity.fullName
        },
        entityInn: {label: 'ИНН организации', value: 'entityInn', map: deal => deal.company.entity.inn},
        entityOgrn: {label: 'ОГРН организации', value: 'entityOgrn', map: deal => deal.company.entity.ogrn},
        entityEmail: {label: 'Email организации', value: 'entityEmail', map: deal => deal.company.entity.contactEmail},
        entityPhone: {
          label: 'Телефон организации',
          value: 'entityPhone',
          map: deal => deal.company.entity.contactPhone
        },
        entitySite: {label: 'Сайт организации', value: 'entitySite', map: deal => deal.company.entity.contactSite},
        entityContactFio: {
          label: 'ФИО контактного лица',
          value: 'entityContactFio',
          map: deal => deal.company.entity.contacts.length ? deal.company.entity.contacts[0].fio : ''
        },
        entityContactPhone: {
          label: 'Раб. телефон контактного лица', value: 'entityContactPhone', map: deal => {
            if (deal.company.entity.contacts.length === 0) {
              return '';
            }
            if (deal.company.entity.contacts[0].phones.length === 0) {
              return '';
            }
            return deal.company.entity.contacts[0].phones[0].value;
          }
        },
        entityContactEmail: {
          label: 'Email контактного лица',
          value: 'entityContactEmail',
          map: deal => {
            if (deal.company.entity.contacts.length === 0) {
              return '';
            }
            if (deal.company.entity.contacts[0].emails.length === 0) {
              return '';
            }
            return deal.company.entity.contacts[0].emails[0].value;
          }
        },
      },
      page: 1,
      itemsPerPage: 10,
      defaultItemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
      debounce: _.debounce(this.loadDeals, 300, {trailing: true}),
    }
  },
  async mounted() {
    this.page = this.query.page ?? getIntegerStorage('crm.deals.page', this.page)
    this.perPage = this.query.perPage ?? getIntegerStorage('crm.deals.perPage', this.perPage)
    if (this.query.from && this.query.to) {
      this.createdAtFilter = {
        from: this.query.from,
        to: this.query.to
      }
    } else if (localStorage.getItem('crm.deals.createdAtFilter')) {
      this.createdAtFilter = JSON.parse(localStorage.getItem('crm.deals.createdAtFilter'));
    }

    this.searchFilter = this.query.search ?? null;

    if (localStorage.getItem('crm.deals.onlyMyDealsFilter')) {
      this.onlyMyDealsFilter = localStorage.getItem('crm.deals.onlyMyDealsFilter') === 'true';
    }
    // if (localStorage.getItem('crm.deals.searchFilter')) {
    //   this.searchFilter = localStorage.getItem('crm.deals.searchFilter');
    // }

    await this.loadStates();
    await this.loadAssignableUsers();
    await this.loadDepartments();
    this.loading = false;

    this.filterSetByQuery();
    await this.loadDeals();
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    query() {
      return this.$route.query
    },
    columnsList() {
      return Object.values(this.availableColumns).map(item => {
        return {
          label: item.label, value:
          item.value
        };
      });
    },
    isEmpty() {
      return !this.loading && this.deals.length === 0;
    },
  },
  methods: {
    filterSetByQuery() {
      if (Object.values(this.query).length === 0) return
      this.page = 1;
      this.createdAtFilter = {
        from: this.query.from ?? null,
        to: this.query.to ?? null,
      }
      this.$refs.dealsTableManagement.queryFilter(this.query);
    },
    clearFilter() {
      this.createdAtFilter = {
        from: null,
        to: null,
      };
      this.onlyMyDealsFilter = false;
      this.searchFilter = null;
      this.page = 1;
      this.itemsPerPage = 10;
      this.$refs.dealsTableManagement.clearFilter();
      this.loadDeals();
      localStorage.removeItem('crm.deals.createdAtFilter');
      localStorage.removeItem('crm.deals.onlyMyDealsFilter');
      localStorage.removeItem('crm.deals.searchFilter');
      localStorage.removeItem('crm.deals.perPage');
      localStorage.removeItem('crm.deals.page');
    },
    openDeal(lead) {
      this.$router.push({name: 'crm-deal', params: {id: lead.id}})
    },
    async loadStates() {
      this.states = await CrmService.getAllStates();
      this.filterList.states.options = this.states.map(state => {
        return {label: state.title, value: state.id};
      });
      this.filterList.states_not.options = this.states.map(state => {
        return {label: state.title, value: state.id};
      });
    },
    async loadAssignableUsers() {
      const result = await ApiUserService.getAssignableUsers();
      this.filterList.managers.options = result.map(state => {
        return {label: state.fio, value: state.id};
      });
      this.filterList.task_author.options = result.map(state => {
        return {label: state.fio, value: state.id};
      });
      this.filterList.task_responsible.options = result.map(state => {
        return {label: state.fio, value: state.id};
      });
    },
    async loadDepartments() {
      const result = await ApiDepartmentService.getDepartments();
      this.filterList.departments.options = result.map(state => {
        return {label: state.title, value: state.id};
      });
    },
    async loadDeals() {
      this.$loader.show()
      await CrmService.getDeals({
        ...this.filter,
        createdAt: this.createdAtFilter,
        onlyMy: this.onlyMyDealsFilter,
        search: this.searchFilter,
      }, this.page, this.itemsPerPage).then((response) => {
        this.deals = response.items;
        this.pagination = {
          total: response.total,
          lastPage: response.lastPage
        };
      });
      this.$loader.hide()
    },
    pageChange(value) {
      this.debounce();
      localStorage.setItem('crm.deals.page', value);
    },
    perPageChange(value) {
      this.page = 1;
      this.debounce();
      localStorage.setItem('crm.deals.perPage', value);
      localStorage.setItem('crm.deals.page', this.page);
    },
    filterChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return;
      }
      this.filter = {...value};
      this.debounce();
    },
    searchFilterChange() {
      localStorage.setItem('crm.deals.searchFilter', this.searchFilter);
      this.debounce();
    },
    searchFilterClear() {
      this.searchFilter = null;
      localStorage.removeItem('crm.deals.searchFilter');
      this.$router.push({name: 'crm-deals'})
      this.debounce();
    },
    onlyMyDealsFilterChange(value) {
      this.onlyMyDealsFilter = !this.onlyMyDealsFilter;
      localStorage.setItem('crm.deals.onlyMyDealsFilter', this.onlyMyDealsFilter);
      this.debounce();
    },
    createdAtFilterChange(value) {
      localStorage.setItem('crm.deals.createdAtFilter', JSON.stringify(value));
      this.debounce();
    },
    columnsChange(value) {
      this.columns = Object.values(value).filter(item => !!this.availableColumns[item.value].map).map(item => {
        return {
          label: item.label,
          value: item.value,
          map: this.availableColumns[item.value].map
        };
      });
    },
    taskCount(deal) {
      const count = deal.tasks.filter(task => task.responsible_id === this.userId).length;
      return count >= 100 ? '99+' : count;
    },
    taskStyle(deal) {
      const newTasks = deal.tasks.filter(task => task.responsible_id === this.userId);
      return {
        'badge-info': newTasks.length === 0,
        'badge-primary': newTasks.length > 0,
      };
    },
    taskTooltip(deal) {
      const tasks = deal.tasks.filter(task => task.responsible_id === this.userId);
      const newTasks = deal.tasks.filter(task => task.responsible_id === this.userId);
      return {
        content: 'Назначено задач: ' + tasks.length + (newTasks.length > 0 ? ('<br/>' + 'Новых: ' + newTasks.length) : ''),
        html: true
      }
    },
  },
  watch: {
    'query.search': function () {
      this.searchFilter = this.query.search ?? null;
      this.loading = false;
      this.loadDeals();
    }
  },
}
</script>

<style lang="scss">
.deal-state {
  &__blue {
    color: #00b2ff;
  }

  &__green {
    color: green;
  }

  &__red {
    color: #ff0c0c;
  }

  &__yellow {
    color: #ffd400;
  }

  &__yellow-light {
    color: rgba(161, 136, 11, 0.4);
  }

  &__pink {
    color: #ff3ac7;
  }

  &__purple {
    color: #d200ff;
  }

  &__purple-light {
    color: #e982ff;
  }

  &__orange {
    color: #fda600;
  }

  &__gray {
    color: #939393;
  }
}
</style>
