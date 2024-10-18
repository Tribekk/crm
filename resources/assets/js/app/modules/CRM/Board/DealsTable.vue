<template>
  <div class="py-4 pr-2 mt-6">
    <table-management
      :filterList="filterList"
      :columnsList="columnsList"
      :defaultColumnsList="columns"
      :disabled="loading"
      name="crm.deals"
      @filter="filterChange"
      @columns="columnsChange"
      class="mb-1"
    />
    <template v-if="!loading">
      <div class="overflow-x-auto px-2">
        <table v-if="!loading" class="table table-report table-agents max-md:table-adaptive sm:mt-2">
          <thead>
          <tr>
            <th v-for="column in columns">
              {{ column.label }}
            </th>
            <th></th>
          </tr>
          </thead>
          <tbody>
          <tr v-for="(deal) in deals" @click="openDeal(deal)" class="cursor-pointer">
            <td v-for="column in columns">
              <span v-if="!!column.map" v-html="column.map(deal)"/>
              <span v-else></span>
            </td>
            <td>
              <div v-if="taskCount(deal)">
                <div class="badge badge-circle cursor-pointer" :class="taskStyle(deal)" v-tooltip="taskTooltip(deal)">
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
import {mapGetters} from "vuex";
import TableManagement from "@app/components/_ui/TableManagement/TableManagement.vue";

export default {
  name: "DealsTable",
  components: {TableManagement, LineLoader, YoPagination, YoNumberItemsPerPage},
  data() {
    return {
      deals: [],
      loading: false,
      states: [],
      filter: {},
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
      columns: [
        {label: 'Наименование сделки', value: 'title', map: deal => deal.title},
        {label: 'ИНН компании', value: 'inn', map: deal => deal.company.entity.inn},
        {label: 'ОГРН компании', value: 'ogrn', map: deal => deal.company.entity.ogrn},
        {label: 'ФИО ответственного', value: 'responsibleFio', map: deal => deal.responsibleUser.fio},
      ],
      availableColumns: {
        title: {label: 'Наименование сделки', value: 'title', map: deal => deal.title},
        state: {
          label: 'Статус', value: 'state', map: deal => {
            const state = this.states.find(s => s.id === deal.state);
            return (!!state ? state.title : deal.state);
          }
        },
        sum: {label: 'Сумма', value: 'sum', map: deal => priceFilter(deal.execSum)},
        inn: {label: 'ИНН компании', value: 'inn', map: deal => deal.company.entity.inn},
        ogrn: {label: 'ОГРН компании', value: 'ogrn', map: deal => deal.company.entity.ogrn},
        name: {label: 'Наименование компании', value: 'name', map: deal => deal.company.entity.fullName},
        email: {label: 'Email компании', value: 'email', map: deal => deal.company.entity.contactEmail},
        phone: {label: 'Телефон компании', value: 'phone', map: deal => deal.company.entity.contactPhone},
        site: {label: 'Сайт компании', value: 'site', map: deal => deal.company.entity.contactSite},
        responsibleFio: {label: 'ФИО ответственного', value: 'responsibleFio', map: deal => deal.responsibleUser.fio},
        responsibleEmail: {
          label: 'Email ответственного',
          value: 'responsibleEmail',
          map: deal => deal.responsibleUser.email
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
      userId: 'user/id',
    }),
    boardId() {
      return this.$route.params.id;
    },
    columnsList() {
      return Object.values(this.availableColumns).map(item => {
        return {
          label: item.label, value:
          item.value
        };
      });
    },
  },
  methods: {
    openDeal(lead) {
      this.$emit('openDeal', lead.id)
    },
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
      await CrmService.getDeals({ ...this.filter, board: this.boardId}, this.page, this.itemsPerPage).then((response) => {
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
    columnsChange(value) {
      this.columns = Object.values(value)
        .filter(item => !!this.availableColumns[item.value].map)
        .map(item => {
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
    async board() {
      await this.setStatuses();
      await this.loadDeals();
    }
  },
}
</script>

<style scoped lang="scss">

.text-blue {
  color: #00b2ff;
}

.text-green {
  color: green;
}

.text-red {
  color: #ff0c0c;
}

.text-yellow {
  color: #ffd91b;
}

.text-yellow-light {
  color: rgba(255, 217, 27, 0.4);
}

.text-pink {
  color: #f5dcd8;
}

.text-purple {
  color: #e3b9ec;
}

.text-purple-light {
  color: #d6d4f0;
}

.text-orange {
  color: #f0b0b0;
}

.text-gray {
  color: #bfbfbf;
}
</style>
