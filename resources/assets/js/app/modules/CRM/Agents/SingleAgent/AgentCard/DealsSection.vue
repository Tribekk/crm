<template>
  <div>
    <div class="p-4 mt-2">
      <div v-if="deals.length === 0" class="alert alert-secondary">
        Сделок не обнаружено
      </div>
      <template v-else>
        <div class="text-right text-gray-400 text-sm">
          {{ dealCount }} сделок на
          <span v-tooltip="{content: getPriceFilter(dealsSum), trigger: 'hover'}">
            {{ dealsSum | humanPriceStringFilter }}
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
