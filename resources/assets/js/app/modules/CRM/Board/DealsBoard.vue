<template>
  <div>
    <smart-filter
      ref="smartFilter"
      :disabled="loading"
      :list="filterList"
      class="mt-4"
      name="crm.tasks"
    />
    <div class="row form-group items-center my-4">
      <div class="col-6">
        <div class="flex justify-space-between items-center">
          <input
            v-model="searchFilter"
            autocomplete="off"
            class="form-control w-full box _md_small mr-2"
            placeholder="Быстрый поиск по наименованию сделки, компании, ИНН, КПП"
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
      <div class="col-6">
        <div class="flex justify-end items-center gap-2">
          <user-multi-select
            v-model="managersFilter"
            :options="userMultiSelectOptions"
            :disabled="loading"
            @input="managersFilterChange"
          />
          <date-range
            v-model="createdAtFilter"
            format="DD.MM.YYYY"
            placeholder="дд.мм.гггг"
            @input="createdAtFilterChange"
            position-from="right"
            position-to="right"
          />
        </div>
      </div>
    </div>

    <div class="mt-4 text-right">
      {{ boardStatTotal.count }} сделок на {{ priceFilter(boardStatTotal.sum) }}
    </div>

    <div v-if="!loading" class="content-wrapper overflow-x-auto mt-6">
      <div v-if="isEmpty" class="alert alert-secondary">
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
      <div v-else class="leads-list mt-2 scroll-top">
        <div class="flex gap-5">
          <deals-column
            v-for="dealsByState in dealsGroupByState"
            :key="dealsByState.state.id"
            :value="dealsByState"
            @openDeal="openDeal"
            @scroll="scroll"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import DealsColumn from "@app/modules/CRM/Board/DealsColumn.vue";
import {mapActions, mapGetters} from "vuex";
import TableManagement from "@app/components/_ui/TableManagement/TableManagement.vue";
import DateRange from "@app/components/_ui/DateRange.vue";
import moment from "moment/moment";
import _ from "lodash";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import {DealClientType, DealProductType, DealSourceChannel, DealSourceType} from "@app/modules/CRM/Enum/EnumList";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import {booleanStorage, forget, objectStorage, remember} from "@/js/api/utils/storage";
import UserMultiSelect from "@/js/api/components/UserMultiSelect.vue";
import ApiUserService from "@/js/api/UserService";
import {priceFilter} from "@/js/api/filters/filters";

export default {
  name: 'DealsBoard',
  components: {
    UserMultiSelect,
    SmartFilter,
    DateRange,
    TableManagement,
    DealsColumn,
  },
  computed: {
    ...mapGetters({
      board: 'deals/board',
      boardStat: 'deals/boardStat',
      dealsGroupByState: 'deals/dealsGroupByState',
    }),
    boardStatTotal() {
      return this.boardStat.total ?? {};
    },
    boardId() {
      return this.$route.params.id;
    },
    isEmpty() {
      return !this.loading && this.dealsGroupByState.length === 0;
    },
  },
  data() {
    return {
      loading: false,
      states: [],
      userMultiSelectOptions: [],
      createdAtFilter: {
        from: moment(new Date()).startOf('month').format('YYYY-MM-DD'),
        to: moment(new Date()).endOf('month').add(1, 'd').format('YYYY-MM-DD'),
      },
      managersFilter: {
        type: 'my',
        selected: [],
      },
      searchFilter: null,
      filterList: {
        states: {label: 'Статусы', value: 'states', type: 'multiselect', options: [],},
        states_not: {label: 'Все статусы, кроме', value: 'states_not', type: 'multiselect', options: [],},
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
        sum_from: {
          label: 'Сумма (руб.), от',
          value: 'sum_from',
          type: 'price',
        },
        sum_to: {
          label: 'Сумма (руб.), до',
          value: 'sum_to',
          type: 'price',
        },
        task_closed_at: {label: 'Задача закрыта', value: 'task_closed_at', type: 'date-range'},
        task_created_at: {label: 'Задача создана', value: 'task_created_at', type: 'date-range'},
        task_author: {label: 'Менеджер по задаче', value: 'task_author', type: 'multiselect', options: []},
        task_responsible: {label: 'Исполнитель по задаче', value: 'task_responsible', type: 'multiselect', options: []},
        task_curator: {label: 'Куратор по задаче', value: 'task_curator', type: 'multiselect', options: []},
        task_statuses: {
          label: 'Статусы задач',
          value: 'task_statuses',
          type: 'multiselect',
          options: Object.values(TaskStatus).map(item => {
            return {label: item.title, value: item.id};
          })
        },
        is_budget_paid_for: {label: 'Ананас оплачен', value: 'is_budget_paid_for', type: 'checkbox'},
      },
      debounce: _.debounce(this.reload, 300, {trailing: true}),
      stateLoading: {},
    };
  },
  async mounted() {
    this.userMultiSelectOptions = await ApiUserService.getGroupByDepartment({managers: true});
    await this.loadStates();
    this.init();
  },
  methods: {
    ...mapActions({
      loadDeals: 'deals/loadDealsForBoard',
      loadDealsForState: 'deals/loadDealsForState',
    }),
    priceFilter(v) {
      return priceFilter(v)
    },
    async scroll(item) {
      if (this.stateLoading[item.state.id]) return
      this.stateLoading[item.state.id] = true
      await this.loadDealsForState({
        state: item.state.id,
        cursor: item.next,
        boardId: this.boardId,
        filter: {
          createdAt: this.createdAtFilter,
          search: this.searchFilter,
          managers: this.managersFilter,
        }
      })
      this.stateLoading[item.state.id] = false
    },
    clearFilter() {
      this.createdAtFilter = {
        from: moment(new Date()).startOf('month').format('YYYY-MM-DD'),
        to: moment(new Date()).endOf('month').add(1, 'd').format('YYYY-MM-DD'),
      };
      this.managersFilter = {
        type: 'my', selected: []
      }
      this.searchFilter = null;
      this.reload();
      forget('crm.deals.createdAtFilter');
      forget('crm.deals.managersFilter');
      forget('crm.deals.searchFilter');
    },
    init() {
      this.createdAtFilter = objectStorage('crm.deals.createdAtFilter', this.createdAtFilter)
      this.managersFilter = objectStorage('crm.deals.managersFilter', this.managersFilter)
      this.reload();
    },
    openDeal(dealId) {
      this.$router.push({name: 'crm-deal', params: {id: dealId}})
    },
    loadStates() {
      if (!this.board.states) {
        return;
      }
      this.states = this.board.states;
      this.filterList.states.options = this.board.states.map(state => {
        return {
          label: state.title,
          value: state.id,
        };
      });
      this.filterList.states_not.options = this.board.states.map(state => {
        return {
          label: state.title,
          value: state.id,
        };
      });
    },
    async reload() {
      this.$loader.show()
      this.loading = true;
      await this.loadDeals({
        boardId: this.boardId,
        filter: {
          createdAt: this.createdAtFilter,
          search: this.searchFilter,
          managers: this.managersFilter,
        }
      });
      this.loading = false;
      this.$loader.hide()

      this.stateLoading = {};
      Object.keys(this.dealsGroupByState).forEach(key => {
        this.stateLoading[key] = false;
      })
    },
    createdAtFilterChange(value) {
      remember('crm.deals.createdAtFilter', value)
      this.debounce();
    },
    managersFilterChange(value) {
      remember('crm.deals.managersFilter', value);
      this.debounce();
    },
    searchFilterChange() {
      remember('crm.deals.searchFilter', this.searchFilter);
      this.debounce();
    },
    searchFilterClear() {
      this.searchFilter = null;
      forget('crm.deals.searchFilter');
      this.loadDeals();
    },
  },
  watch: {
    'boardId': {
      immediate: true,
      handler() {
        this.init();
      },
    }
  }
};
</script>

<style lang="scss" scoped>

.leads-list {
  display: flex;
  gap: 20px;
}

@media (max-width: 480px) {
  .leads-list {
    overflow-x: scroll;
  }
}
</style>

