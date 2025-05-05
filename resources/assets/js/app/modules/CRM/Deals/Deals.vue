<template>
  <div class="content">
    <div class="flex justify-space-between mb-4">
      <div>
        <h1 class="inline-block vertical-align-middle">Сделки</h1>
      </div>
      <div class="text-right flex item-center gap-2">
        <button @click="showAddDealModal" class="yo-control yo-button btn" v-tooltip="'Добавить сделку'">
          Добавить сделку
        </button>
        <button class="yo-control yo-button btn" v-tooltip="'Настройка внешнего вида'">
          <i class="pi pi-ellipsis-v"/>
        </button>
      </div>
    </div>
    <!-- Фильтр -->
    <deals-filter ref="dealsFilter" :loading="loading" @change="filterOnChange"/>
    <!-- Статистика -->
    <div class="text-right text-gray-400">
      {{ priceFilter(stat.count) }} сделок на {{ priceFilter(stat.preliminaryBudget) }}
    </div>
    <!-- Список -->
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
import {priceFilter} from "@/js/api/filters/filters";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import {mapGetters} from "vuex";
import TableManagement from "@app/components/_ui/TableManagement/TableManagement.vue";
import {DealClientType} from "@app/modules/CRM/Enum/EnumList";
import DateRange from "@app/components/_ui/DateRange.vue";
import moment from "moment";
import _ from "lodash";
import {integerStorage, remember} from "@/js/api/utils/storage";
import UserMultiSelect from "@/js/api/components/UserMultiSelect.vue";
import DealsFilter from "@app/modules/CRM/Deals/DealsFilter.vue";

export default {
  name: "Deals",
  components: {
    DealsFilter,
    UserMultiSelect,
    DateRange,
    TableManagement,
    LineLoader,
    YoPagination,
    YoNumberItemsPerPage
  },
  data() {
    return {
      DealClientType,
      deals: [],
      stat: {
        preliminaryBudget: 0,
        count: 0,
      },
      loading: false,
      states: [],
      filter: {},
      columns: [
        {label: 'Наименование сделки', value: 'title', map: deal => deal.title},
        {label: 'ИНН организации', value: 'entityInn', map: deal => deal.company?.entity?.inn ?? null},
        {label: 'ОГРН организации', value: 'entityOgrn', map: deal => deal.company?.entity?.ogrn ?? null},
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
        productType: {label: 'Вид БГ', value: 'productType', map: deal => deal.productTypeTitle},
        sourceType: {label: 'Источник', value: 'sourceType', map: deal => deal.sourceTypeTitle},
        sourceChannel: {label: 'Канал источника', value: 'sourceChannel', map: deal => deal.sourceChannelTitle},
        managerFio: {label: 'Менеджер', value: 'managerFio', map: deal => deal.manager?.fio ?? ''},
        managerDepartment: {label: 'Отдел', value: 'managerDepartment', map: deal => deal.managerDepartment ?? '' },
        hasBeenInAnalytics: {
          label: 'Была в отделе аналитики',
          value: 'hasBeenInAnalytics',
          map: deal => deal.hasBeenInAnalytics ? 'Да' : 'Нет'
        },
        refusalReason: {label: 'Причина отказа', value: 'refusalReason', map: deal => deal.refusalReason},
        entityFullName: {
          label: 'Наименование организации',
          value: 'entityFullName',
          map: deal => deal.company?.entity?.fullName ?? null
        },
        entityInn: {label: 'ИНН организации', value: 'entityInn', map: deal => deal.company?.entity?.inn ?? null},
        entityOgrn: {label: 'ОГРН организации', value: 'entityOgrn', map: deal => deal.company?.entity?.ogrn ?? null},
        entityEmail: {label: 'Email организации', value: 'entityEmail', map: deal => deal.company?.entity?.contactEmail ?? null},
        entityPhone: {
          label: 'Телефон организации',
          value: 'entityPhone',
          map: deal => deal.company?.entity?.contactPhone ?? null
        },
        entitySite: {label: 'Сайт организации', value: 'entitySite', map: deal => deal.company?.entity?.contactSite ?? ''},
        entityContactFio: {
          label: 'ФИО контактного лица',
          value: 'entityContactFio',
          map: deal => deal.company?.entity?.contacts[0]?.fio ?? ''
        },
        entityContactPhone: {
          label: 'Раб. телефон контактного лица', value: 'entityContactPhone', map: deal => {
            return deal.company?.entity?.contacts[0]?.phone ?? '';
          }
        },
        entityContactEmail: {
          label: 'Email контактного лица', value: 'entityContactEmail', map: deal => {
            return deal.company?.entity?.contacts[0]?.email ?? '';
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
      debounce: _.debounce(this.loadDeals, 500, {trailing: true}),
    }
  },
  async mounted() {
    await this.loadStates();
    this.itemsPerPage = integerStorage('crm.deals.itemsPerPage', this.itemsPerPage)
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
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
    clearFilter() {
      this.$refs.dealsFilter.clear()
    },
    openDeal(lead) {
      this.$router.push({name: 'crm-deal', params: {id: lead.id}})
    },
    async loadStates() {
      this.states = await CrmService.getAllStates()
    },
    async loadDeals() {
      this.loading = true
      this.$loader.show()
      await CrmService.getDeals(this.filter, this.page, this.itemsPerPage).then((response) => {
        this.deals = response.items;
        this.pagination = {
          total: response.total,
          lastPage: response.lastPage
        };
        this.stat = { ...response.stat }
      });
      this.$loader.hide()
      this.loading = false
    },
    showAddDealModal() {
      this.$router.push({name: 'crm-new-deal',})
    },
    pageChange(value) {
      this.debounce();
      remember('crm.deals.page', value);
    },
    perPageChange(value) {
      this.page = 1;
      this.debounce();
      remember('crm.deals.itemsPerPage', value);
      remember('crm.deals.page', this.page);
    },
    filterOnChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return
      }
      this.filter = {...value}
      this.debounce()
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
      const count = (deal.tasks ?? []).filter(task => task.responsible_id === this.userId).length;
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
    priceFilter(v) {
      return priceFilter(v)
    },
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
