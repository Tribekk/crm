<template>
  <div>
    <line-loader v-if="loading" />
    <template v-else>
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
          @click="$emit('clear')"
        />
      </div>

      <template v-else>
        <!-- Статистика -->
        <div class="text-right text-muted mb-2">
          {{ priceFilter(stat.count) }} сделок на {{ priceFilter(stat.budgetCompany) }}
        </div>

        <!-- Таблица -->
        <div class="overflow-x-auto px-2">
          <table class="table table-report table-agents sm:mt-2">
            <thead>
              <tr>
                <th v-for="column in columns" :key="column.label">
                  {{ column.label }}
                </th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(deal, index) in deals"
                :key="deal.id"
                class="cursor-pointer hover:bg-hover"
                @click="openDeal(deal)"
              >
                <td v-for="column in columns" :key="column.label">
                  <span v-if="!!column.map" v-html="column.map(deal)" />
                </td>
                <td>
                  <div v-if="taskCount(deal)">
                    <div
                      v-tooltip="taskTooltip(deal)"
                      :class="['badge badge-circle', taskStyle(deal)]"
                      class="cursor-pointer"
                    >
                      {{ taskCount(deal) }}
                    </div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Пагинация -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-2 mt-4">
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
  </div>
</template>

<script>

import CrmService from "@/js/api/CRM/CrmService";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import {mapGetters} from "vuex";
import _ from "lodash";
import {integerStorage, remember} from "@/js/api/utils/storage";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import {priceFilter} from "@/js/api/filters/filters";


export default {
  name: "DealsTableView",
  components: {
    YoPagination,
    YoNumberItemsPerPage,
    LineLoader,
  },
  props: {
    columns: {
      type: Array,
      default: () => []
    },
    filter: {
      type: Object,
      default: () => {
      }
    },
  },
  data() {
    return {
      deals: [],
      stat: {
        budgetCompany: 0,
        preliminaryBudget: 0,
        count: 0,
      },
      loading: false,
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
    this.itemsPerPage = integerStorage('crm.deals.itemsPerPage', this.itemsPerPage)
    this.loadDeals()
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
    async loadDeals() {
      this.loading = true
      this.$loader.show()
      await CrmService.getDeals(this.filter, this.page, this.itemsPerPage).then((response) => {
        this.deals = response.items;
        this.pagination = {
          total: response.total,
          lastPage: response.lastPage
        };
        this.stat = {...response.stat}
      });
      this.$loader.hide()
      this.loading = false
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
    openDeal(lead) {
      this.$router.push({name: 'crm-deal', params: {id: lead.id}})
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
  },
  watch: {
    filter: {
      deep: true,
      handler() {
        this.debounce()
      },
    }
  },
}
</script>

<style lang="scss">
.text-muted {
  color: #999; // $text-muted
}

.hover\:bg-hover:hover {
  background-color: rgba(0, 0, 0, 0.03); // $hover
}

// Цвета для статусов сделок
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

