<template>
  <div>
    <div class="p-4 mt-2">
      <div v-if="!deals.length" class="alert alert-secondary">
        Сделок с данным клиентом не обнаружено
      </div>
      <template v-else>
        <div class="text-right text-gray-400 text-sm">
          {{ dealCount }} сделок на
          <span v-tooltip="{content: getPriceFilter(dealsSum), trigger: 'hover'}">
            {{ dealsSum | humanPriceStringFilter }}
          </span>
        </div>
        <div class="text-right text-gray-400 text-sm">
          бюджет по компании:
          <span v-tooltip="{content: getPriceFilter(dealsBudget), trigger: 'hover'}">
            {{ dealsBudget | humanPriceStringFilter }}
          </span>
        </div>
        <div v-for="deal in deals" class="flex gap-3 flex-col mt-4">
          <div class="flex flex-col border p-2 comment-block">
            <div class="flex justify-space-between gap-3">
              <router-link :to="{name:'crm-deal', params: {id: deal.id}}" class="flex gap-4 text-black text-decoration-none">
                <b>{{ deal.title }}</b>
                <div class="text-gray-400" v-tooltip="'Бюджет по сделке'">₽ {{ deal.budgetCompany | priceFilter }}</div>
              </router-link>
              <div class="text-gray-400">{{ deal.createdAt | dateFormat }}</div>
            </div>
            <div class="mt-2 text-sm text-gray-400 flex items-center">
              <i class="pi pi-user mr-2" v-tooltip="'Ответственный по сделке'"/>
              <span v-tooltip="'Ответственный по сделке'">{{ deal.responsibleUser.fio }}</span>
            </div>
            <div class="flex mt-4">
              <router-link :to="{name:'crm-deal-board', params: {id: deal.board.id}}" class="badge badge-secondary text-white">
                {{ deal.board.title }}
              </router-link>
              <div :class="getStateStyle(deal)" class="badge badge-secondary ml-1">
                {{ getStateTitle(deal) }}
              </div>
            </div>
            <div class="mt-4 text-sm text-gray-400 flex items-center">
              {{ deal.hasTasks ? 'Есть задачи по сделке' : 'Задач по сделке нет' }}
            </div>
          </div>
        </div>
      </template>
    </div>
    <div v-if="this.boards.length !== 0" class="p-4 bg-primary absolute bottom-0 w-full flex gap-2 items-center justify-space-between">
      <yo-select
        v-model="boardId"
        :list="boards"
        option-key="title"
        placeholder="Выберите воронку"
        value-key="id"
      />
      <yo-button
        :disabled="!boardId"
        class-list="btn-sm bg-white text-black"
        label="Создать сделку"
        @click="addDeal"
      />
    </div>
  </div>
</template>
<script>

import {mapGetters} from "vuex";
import {format, parseISO} from "date-fns";
import {priceFilter, humanPriceStringFilter} from "@/js/api/filters/filters";
import CrmService from "@/js/api/CRM/CrmService";
import YoSelect from "@/js/api/components/YoSelect.vue";

export default {
  name: "DealsSection",
  components: {YoSelect},
  data() {
    return {
      boardId: null,
      boards: [],
      states: [],
    };
  },
  filters: {
    priceFilter,
    humanPriceStringFilter,
    dateFormat(v) {
      if (!v) return '-';
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
  computed: {
    ...mapGetters({
      company: 'company/company',
      deals: 'company/companyDeals',
    }),
    dealCount() {
      return this.deals.length
    },
    dealsSum() {
      return this.deals.reduce((partialSum, a) => partialSum + a.sum, 0);
    },
    dealsBudget() {
      return this.deals.filter(d => d.state === 'PAID').reduce((partialSum, a) => partialSum + a.budgetCompany, 0);
    },
  },
  mounted() {
    this.loadBoards();
  },
  methods: {
    async loadBoards() {
      await CrmService.getBoardsVerbose().then((response) => {
        this.boards = response;
        response.forEach(board => {
          this.states = this.states.concat(board.states);
        });
        this.boardId = this.boards.length !== 0 ? this.boards[0].id : null;
      });
    },
    getStateTitle(deal) {
      const state = this.states.find(s => s.id === deal.state);
      return !!state ? state.title : deal.state;
    },
    getStateStyle(deal) {
      const state = this.states.find(s => s.id === deal.state);
      return 'deal-badge__' + (!!state ? state.color : 'blue');
    },
    addDeal() {
      this.$router.push({
        name: 'crm-new-deal',
        params: {
          boardId: String(this.boardId),
          company: this.company,
        }
      })
    },
    getPriceFilter(v) {
      return priceFilter(v)
    }
  },
}
</script>

<style lang="scss" scoped>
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
