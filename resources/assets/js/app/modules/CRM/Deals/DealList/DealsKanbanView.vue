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
        <div class="overflow-x-auto px-2">
          <!-- Статистика -->
          <div class="text-right text-muted mb-2">
            {{ priceFilter(stat.count) }} сделок на {{ priceFilter(stat.budgetCompany) }}
          </div>

          <!-- Канбан -->
          <div class="flex gap-4 md:gap-6 xl:gap-8 scroll-top overflow-x-auto pb-2">
            <deals-kanban-column
              v-for="dealsByState in deals"
              :key="dealsByState.state.id"
              :value="dealsByState"
              :columns="columns"
              @openDeal="openDeal"
              @scroll="scroll"
            />
          </div>
        </div>
      </template>
    </template>
  </div>
</template>

<script>

import CrmService from "@/js/api/CRM/CrmService";
import {mapGetters} from "vuex";
import _ from "lodash";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import {priceFilter} from "@/js/api/filters/filters";
import DealsKanbanColumn from "@app/modules/CRM/Deals/DealList/DealsKanbanColumn.vue";

export default {
  name: "DealsKanbanView",
  components: {
    DealsKanbanColumn,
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
      deals: {},
      stat: {
        budgetCompany: 0,
        preliminaryBudget: 0,
        count: 0,
      },
      loading: false,
      debounce: _.debounce(this.loadDeals, 500, {trailing: true}),
      stateLoading: {},
    }
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    isEmpty() {
      return !this.loading && Object.values(this.deals).filter(state => state.deals.length !== 0).length === 0
    },
  },
  mounted() {
    this.loadDeals()
  },
  methods: {
    async loadDeals() {
      this.loading = true
      this.$loader.show()
      await CrmService.getDealsWithCursor(this.filter).then((response) => {
        this.deals = { ...response.items }
        this.stat = {...response.stat}
      });
      this.$loader.hide()
      this.loading = false
    },
    async scroll(item) {
      if (this.stateLoading[item.state.id]) return
      this.stateLoading[item.state.id] = true
      await CrmService.getDealsWithCursor(this.filter, item.next, item.state.id).then((response) => {
        const deals = { ...this.deals }
        deals[item.state.id] = {
          ...deals[item.state.id],
          deals: this.deals[item.state.id].deals.concat(response.items[item.state.id].deals),
          next: response.items[item.state.id].next
        }
        this.deals = { ...deals }
      });
      this.stateLoading[item.state.id] = false
    },
    // taskCount(deal) {
    //   const count = (deal.tasks ?? []).filter(task => task.responsible_id === this.userId).length;
    //   return count >= 100 ? '99+' : count;
    // },
    // taskStyle(deal) {
    //   const newTasks = deal.tasks.filter(task => task.responsible_id === this.userId);
    //   return {
    //     'badge-info': newTasks.length === 0,
    //     'badge-primary': newTasks.length > 0,
    //   };
    // },
    // taskTooltip(deal) {
    //   const tasks = deal.tasks.filter(task => task.responsible_id === this.userId);
    //   const newTasks = deal.tasks.filter(task => task.responsible_id === this.userId);
    //   return {
    //     content: 'Назначено задач: ' + tasks.length + (newTasks.length > 0 ? ('<br/>' + 'Новых: ' + newTasks.length) : ''),
    //     html: true
    //   }
    // }
    priceFilter(v) {
      return priceFilter(v)
    },
    openDeal(lead) {
      this.$router.push({name: 'crm-deal', params: {id: lead.id}})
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
  color: #999;
}

.scroll-top {
  scrollbar-width: thin;
  scrollbar-color: #ccc transparent;
  overflow-x: auto;

  &::-webkit-scrollbar {
    height: 6px;
  }

  &::-webkit-scrollbar-thumb {
    background-color: #ccc;
    border-radius: 8px;
  }

  &::-webkit-scrollbar-track {
    background-color: transparent;
  }
}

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

