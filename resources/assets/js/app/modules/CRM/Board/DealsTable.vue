<template>
  <div class="py-4 pr-2 mt-6">
    <smart-filter
      :list="filterList"
      :disabled="loading"
      name="crm.deals"
      @change="filterChange"
    />
    <template v-if="!loading">
      <div class="overflow-x-auto px-2">
        <table v-if="!loading" class="table table-report table-agents max-md:table-adaptive sm:mt-2">
          <thead>
          <tr>
            <th>Наименование</th>
            <th>Статус</th>
            <th>Сумма</th>
            <th>ИНН компании</th>
            <th>ОГРН компании</th>
            <th>Наименование компании</th>
            <th>Email компании</th>
            <th>Телефон компании</th>
            <th>Сайт компании</th>
            <th>ФИО ответственного</th>
            <th>Email ответственного</th>
          </tr>
          </thead>
          <tbody>
          <tr v-for="(deal) in deals">
            <td>{{ deal.title }}</td>
            <td :class="getStateStyle(deal)">
              {{ getStateTitle(deal) }}
            </td>
            <td>
              {{ deal.execSum | priceFilter }}
            </td>
            <td>{{ deal.company.entity.inn }}</td>
            <td>{{ deal.company.entity.ogrn }}</td>
            <td>{{ deal.company.entity.fullName }}</td>
            <td>{{ deal.company.entity.contactEmail }}</td>
            <td>{{ deal.company.entity.contactPhone }}</td>
            <td>{{ deal.company.entity.contactSite }}</td>
            <td>{{ deal.responsibleUser.fio }}</td>
            <td>{{ deal.responsibleUser.email }}</td>
          </tr>
          </tbody>
        </table>
      </div>
      <div class="flex flex-col sm:flex-row justify-space-between mb-2">
        <yo-pagination
          @input="pageChange"
          v-model="page"
          :pageCount="pagination.lastPage"
          class="intro-y"
        />
        <yo-number-items-per-page
          @input="perPageChange"
          v-model="itemsPerPage"
        />
      </div>
    </template>
    <line-loader v-else/>
  </div>
</template>
<script>

import CrmService from "@/js/api/CRM/CrmService";
import {priceFilter} from "@app/util/filters";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import {mapGetters} from "vuex";

export default {
  name: "DealsTable",
  components: {SmartFilter, LineLoader, YoPagination, YoNumberItemsPerPage},
  filters: {
    priceFilter,
  },
  data() {
    return {
      deals: [],
      loading: false,
      filter: [],
      states: [],
      filterList: {
        states: {
          label: 'Статусы',
          value: 'states',
          type: 'multiselect',
          options: [],
        },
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
      },
      page: 1,
      itemsPerPage: 10,
      defaultItemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
    }
  },
  async mounted() {
    this.page = parseInt(localStorage.getItem('crm.deals.page') ?? this.page, 10);
    this.perPage = parseInt(localStorage.getItem('crm.deals.perPage') ?? this.perPage, 10);
    this.setStatuses();
    await this.loadDeals();
  },
  computed: {
    ...mapGetters({
      board: 'deals/board',
    }),
  },
  methods: {
    setStatuses() {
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
    },
    async loadDeals() {
      this.loading = true;
      await CrmService.getDeals(this.filter, this.page, this.itemsPerPage).then((response) => {
        this.deals = response.items;
        this.pagination = {
          total: response.total,
          lastPage: response.lastPage
        };
      });
      this.loading = false;
    },
    pageChange(value) {
      this.loadDeals();
      localStorage.setItem('crm.deals.page', value);
    },
    perPageChange(value) {
      this.page = 1;
      this.loadDeals();
      localStorage.setItem('crm.deals.perPage', value);
      localStorage.setItem('crm.deals.page', this.page);
    },
    filterChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return;
      }
      this.filter = {...value};
      this.loadDeals();
    },
    getStateTitle(deal) {
      const state = this.states.find(s => s.id === deal.state);
      return !!state ? state.title : deal.state;
    },
    getStateStyle(deal) {
      const state = this.states.find(s => s.id === deal.state);
      return 'text__' + (!!state ? state.color : 'blue');
    },
  },
  watch: {
    board() {
      this.setStatuses();
    }
  },
}
</script>

<style scoped lang="scss">
.text {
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
    color: #ffd91b;
  }

  &__yellow-light {
    color: rgba(255, 217, 27, 0.4);
  }

  &__pink {
    color: #f5dcd8;
  }

  &__purple {
    color: #e3b9ec;
  }

  &__purple-light {
    color: #d6d4f0;
  }

  &__orange {
    color: #f0b0b0;
  }

  &__gray {
    color: #bfbfbf;
  }
}
</style>
