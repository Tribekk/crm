<template>
  <div class="px-3 mt-6">
    <template v-if="!loading">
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

export default {
  name: "DealsTable",
  components: {LineLoader, YoPagination, YoNumberItemsPerPage},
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
        boards: {
          label: 'Доски',
          value: 'boards',
          type: 'multiselect',
          options: [],
        },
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
    // this.page = localStorage.getItem('crm.deals.page') ?? this.page;
    // this.perPage = parseInt(localStorage.getItem('crm.deals.perPage') ?? this.perPage, 10);
    await this.loadBoards();
    await this.loadDeals();
  },
  methods: {
    async loadBoards() {
      await CrmService.getBoardsVerbose().then((response) => {
        response.forEach(board => {
          this.states = this.states.concat(board.states);
        });
        this.filterList.boards.options = response.map(board => {
          return {
            label: board.title,
            value: board.id,
          };
        });
        this.filterList.states.options = this.states.map(state => {
          return {
            label: state.title,
            value: state.id,
          };
        });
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
    getStateTitle(deal) {
      const state = this.states.find(s => s.id === deal.state);
      return !!state ? state.title : deal.state;
    },
    getStateStyle(deal) {
      const state = this.states.find(s => s.id === deal.state);
      return 'text__' + (!!state ? state.color : 'blue');
    },
  },
  // filters: {
  //   humanPriceStringFilter,
  //   priceFilter,
  // },
  // computed: {
  //   ...mapGetters({
  //     boardDeals: 'deals/deals',
  //   }),
  //   deals() {
  //     return this.boardDeals.filter(deal => deal.state === this.state.id);
  //   },
  //   stateStyle() {
  //     return 'leads-column-head__' + (this.state.color ?? 'blue');
  //   },
  //   stateCount() {
  //     return this.deals.length;
  //   },
  //   stateSum() {
  //     return this.deals.reduce((sum, deal) => sum + parseInt(deal.execSum, 10), 0);
  //   },
  // },
  // methods: {
  //   priceFilter,
  //   openDeal(lead) {
  //     this.$emit('openDeal', lead.id)
  //   },
  // }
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
