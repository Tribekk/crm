<template>
  <div class="p-4 mt-2">
    <div v-if="!deals.length" class="alert alert-secondary">
      Сделок не обнаружено
    </div>

    <template v-else>
      <div class="text-right text-gray-400 text-sm">
        {{ dealCount }} сделок на
        <span v-tooltip="{content: getPriceFilter(dealsSum), trigger: 'hover'}">
          {{ dealsSum | humanPriceStringFilter }}
        </span>
      </div>

      <div v-for="deal in deals" :key="deal.id" class="mt-4">
        <div class="flex flex-col rounded-xl border border-gray-200 p-4 bg-white shadow-sm">
          <div class="flex justify-between items-start">
            <router-link
              :to="{name:'crm-deal', params: {id: deal.id}}"
              class="text-black text-decoration-none"
            >
              <div class="text-base font-medium">{{ deal.title }}</div>
            </router-link>
            <div class="text-sm text-gray-400">{{ deal.createdAt | dateFormat }}</div>
          </div>

          <div class="flex justify-between items-center text-sm mt-2">
            <div class="text-gray-400">Бюджет по сделке:</div>
            <div class="text-gray-800 font-medium">₽ {{ deal.budgetCompany | priceFilter }}</div>
          </div>

          <div class="mt-2 text-sm text-gray-400 flex items-center">
            <i class="pi pi-user mr-2" />
            {{ deal.responsibleUser.fio }}
          </div>

          <div class="mt-3 flex flex-wrap gap-2">
            <router-link
              :to="{name:'crm-deals', query: {board: deal.board.id}}"
              class="badge badge-secondary text-white"
            >
              {{ deal.board.title }}
            </router-link>
            <div :class="getStateStyle(deal)" class="badge badge-secondary">
              {{ getStateTitle(deal) }}
            </div>
          </div>

          <div class="mt-3 text-sm text-gray-400">
            {{ deal.hasTasks ? 'Есть задачи по сделке' : 'Задач по сделке нет' }}
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script>

import ApiAgentService from "@/js/api/AgentService";
import {dateFormat, humanPriceStringFilter, moreTextFilter, priceFilter} from "@/js/api/filters/filters";
import CrmService from "@/js/api/CRM/CrmService";

export default {
  name: "DealsSection",
  props: {
    agent: {
      type: Object,
      required: true
    },
  },
  filters: {
    humanPriceStringFilter,
    priceFilter,
    dateFormat,
  },
  data() {
    return {
      deals: [],
      states: [],
    };
  },
  async mounted() {
    await this.loadBoards();
    await this.getDeals();
  },
  computed: {
    agentId() {
      return this.$route.params.id
    },
    isNewAgent() {
      return !this.agentId
    },
    dealCount() {
      return this.deals.length
    },
    dealsSum() {
      return this.deals.reduce((partialSum, a) => partialSum + a.sum, 0);
    },
  },
  methods: {
    async loadBoards() {
      await CrmService.getBoardsVerbose().then((response) => {
        response.forEach(board => {
          this.states = this.states.concat(board.states);
        });
      });
    },
    async getDeals() {
      this.deals = await ApiAgentService.getDeals(this.agentId)
    },
    moreTextFilter(v) {
      return moreTextFilter(v, 100);
    },
    getStateTitle(deal) {
      const state = this.states.find(s => s.id === deal.state);
      return !!state ? state.title : deal.state;
    },
    getStateStyle(deal) {
      const state = this.states.find(s => s.id === deal.state);
      return 'deal-badge__' + (!!state ? state.color : 'blue');
    },
    getPriceFilter(v) {
      return priceFilter(v)
    }
  },
  watch: {
  },
}
</script>
