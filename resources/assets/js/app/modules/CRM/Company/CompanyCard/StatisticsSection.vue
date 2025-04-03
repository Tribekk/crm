<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-4 gap-2">
      <div class="text-xl text-gray-400 col-span-3">
        Статистика компании
      </div>
      <div class="col-span-2 text-gray-400">Дата компании на платформе:</div>
      <div class="col-span-2">
        {{ statistics.createdAt | dateTimeFilter }}
      </div>
      <div class="col-span-2 text-gray-400">Общий доход, руб.</div>
      <div class="col-span-2">
        {{ statistics.budget | priceFilter }} руб.
      </div>
      <div class="col-span-2 text-gray-400">Потрачено времени</div>
      <div class="col-span-2">
        {{ statistics.hours }}
      </div>
    </div>
  </div>
</template>
<script>

import CrmCompanyService from "@/js/api/CRM/CrmCompanyService";
import {dateFormat, dateTimeFilter, priceFilter} from "@/js/api/filters/filters";

export default {
  name: "StatisticsSection",
  data() {
    return {
      statistics: {}
    };
  },
  async created() {
    await this.load()
  },
  filters: {
    dateTimeFilter,
    priceFilter,
  },
  computed: {
    companyId() {
      return this.$route.params.id
    },
  },
  methods: {
    async load() {
      this.statistics = await CrmCompanyService.getCompanyStatistics(this.companyId)
    },
  },
}
</script>
