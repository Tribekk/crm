<template>
  <div class="content">
    <smart-filter
      :list="filterList"
      :disabled="loading"
      name="crm.deals"
      @change="filterChange"
    />
    <div class="overflow-x-auto -mx-2 px-3 mt-6">
      <template v-if="!loading">
        <div>
          <div
            v-for="(deal) in deals"
            :key="deals.id"
            class="box p-5 mb-6 relative deal"
          >
            <div class="flex justify-space-between items-center">
              <div class="text-lg text-inherit">
                <router-link
                  :to="{name: 'crm-deal', params: {id: deal.id}}"
                >
                  {{ deal.title }}
                </router-link>
              </div>
              <div class="flex">
                <div class="badge badge-info" :class="getStateStyle(deal)">
                  {{ getStateTitle(deal) }}
                </div>
                <div v-for="(tag, i) in deal.tags" :key="i" class="badge badge-info">
                  {{ tag }}
                </div>
              </div>
            </div>
            <div class="mt-4 flex justify-space-between">
              <div>
                <i class="pi pi-building mr-1 inline-block vertical-align-middle"/>
                <span>
                {{ deal.company.entity.fullName }}
                  <i
                    class="pi pi-copy text-gray-400 cursor-pointer"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.company.entity.fullName"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
              </span>
              </div>
              <div>
                <div class="mt-1">
                  <small class="text-gray-400">ИНН</small>
                  <small class="ml-1">
                    {{ deal.company.entity.inn }}
                    <i
                      class="pi pi-copy text-gray-400 cursor-pointer"
                      v-tooltip="{content: 'Копировать'}"
                      v-clipboard="() => deal.company.entity.inn"
                      v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                    />
                  </small>
                  <small class="ml-2 text-gray-400">ОГРН</small>
                  <small class="ml-1">
                    {{ deal.company.entity.ogrn }}
                    <i
                      class="pi pi-copy text-gray-400 cursor-pointer"
                      v-tooltip="{content: 'Копировать'}"
                      v-clipboard="() => deal.company.entity.ogrn"
                      v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                    />
                  </small>
                </div>
              </div>
            </div>
            <div class="mt-4 flex justify-space-between">
              <div>
                <i class="pi pi-user mr-1 inline-block vertical-align-middle"/>
                <span>
                {{ deal.responsibleUser.fio }}
                  <i
                    class="pi pi-copy text-gray-400 cursor-pointer"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.responsibleUser.fio"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
              </span>
              </div>
              <div>
                <div class="mt-1">
                  <small class="ml-1">
                    <i class="pi pi-at text-gray-400 inline-block vertical-align-middle"/>
                    <a :href="`mailto:${deal.responsibleUser.email}`"
                       class="text-black text-underline inline-block vertical-align-middle">
                      <span class="ml-1">{{ deal.responsibleUser.email }}</span>
                    </a>
                    <i
                      class="ml-1 pi pi-copy text-gray-400 cursor-pointer inline-block vertical-align-middle"
                      v-tooltip="{content: 'Копировать'}"
                      v-clipboard="() => deal.responsibleUser.email"
                      v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                    />
                  </small>
                </div>
              </div>
            </div>
            <div class="mt-4 flex justify-space-between">
              <div>
                <i class="pi pi-money-bill mr-1 inline-block vertical-align-middle"/>
                <span>
                ₽ {{ deal.execSum | priceFilter }}
              </span>
              </div>
            </div>
          </div>
        </div>
        <div
          class="flex flex-col sm:flex-row justify-space-between "
        >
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
  </div>
</template>
<script>
import {priceFilter} from "@app/util/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import CrmService from "@/js/api/CRM/CrmService";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";

export default {
  name: "Deals",
  components: {YoNumberItemsPerPage, YoPagination, SmartFilter, LineLoader},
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
    this.page = localStorage.getItem('crm.deals.page') ?? this.page;
    this.perPage = parseInt(localStorage.getItem('crm.deals.perPage') ?? this.perPage, 10);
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
      return 'deal-badge__' + (!!state ? state.color : 'blue');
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
  },
}
</script>

<style scoped lang="scss">
.deal {
  a {
    color: rgb(var(--color-black));
    &:hover {
      text-decoration: underline;
    }
  }
}
.deal-badge {
  &__blue {
    background: #00b2ff;
  }

  &__green {
    background: green;
  }

  &__red {
    background: #ff0c0c;
  }

  &__yellow {
    background: #ffd91b;
  }

  &__yellow-light {
    background: rgba(255, 217, 27, 0.4);
  }

  &__pink {
    background: #f5dcd8;
  }

  &__purple {
    background: #e3b9ec;
  }

  &__purple-light {
    background: #d6d4f0;
  }

  &__orange {
    background: #f0b0b0;
  }

  &__gray {
    background: #bfbfbf;
  }
}
</style>
