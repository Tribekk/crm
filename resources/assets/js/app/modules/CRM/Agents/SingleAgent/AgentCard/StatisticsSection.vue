<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-4 gap-2">
      <div class="col-span-2 text-gray-400">Кол-во выданных, шт.</div>
      <div class="col-span-2">
        {{ stat.count }}
      </div>
      <div class="col-span-2 text-gray-400">Сумма выданных, руб.</div>
      <div class="col-span-2">
        {{ stat.sum | priceFilter }}
      </div>
      <div class="col-span-2 text-gray-400">Бюджет общий, руб.</div>
      <div class="col-span-2">
        {{ stat.budgetCompanySum | priceFilter }}
      </div>
      <div class="col-span-2 text-gray-400">Конверсия, шт.</div>
      <div class="col-span-2">
        {{ stat.conversion }}%
      </div>
    </div>
  </div>
</template>
<script>

import ApiAgentService from "@/js/api/AgentService";
import {priceFilter} from "@/js/api/filters/filters";

export default {
  name: "StatisticsSection",
  props: {
    agent: {
      type: Object,
      required: true
    },
  },
  filters: {
    priceFilter,
  },
  data() {
    return {
      stat: [],
    };
  },
  async mounted() {
    await this.getDealStatistics();
  },
  computed: {
    agentId() {
      return this.$route.params.id
    },
    isNewAgent() {
      return !this.agentId
    },
  },
  methods: {
    async getDealStatistics() {
      const response = await ApiAgentService.getDealStatistics(this.agentId)
      this.stat = {...response}
    },
  },
  watch: {
  },
}
</script>
