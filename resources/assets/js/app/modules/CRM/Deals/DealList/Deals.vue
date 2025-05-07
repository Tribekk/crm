<template>
  <div class="content">
    <div class="flex justify-space-between mb-4">
      <div>
        <h1 class="inline-block vertical-align-middle">Сделки</h1>
      </div>
      <div class="text-right flex item-center gap-2">
        <div>
          <button @click="showAddDealModal" class="yo-control yo-button btn btn-sm" v-tooltip="'Добавить сделку'">
            Добавить сделку
          </button>
        </div>
        <deal-list-settings @change="viewOnChange"/>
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
import DealsFilter from "@app/modules/CRM/Deals/DealList/DealsFilter.vue";
import DealListSettings from "@app/modules/CRM/Deals/DealList/DealsListSettings.vue";

export default {
  name: "Deals",
  components: {
    DealListSettings,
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
      columns: [],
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
    viewOnChange(value) {
      this.columns = value.columns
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
