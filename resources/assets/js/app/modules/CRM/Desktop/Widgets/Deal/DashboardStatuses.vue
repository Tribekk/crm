<template>
  <div>
    <template v-for="board in data">
      <div class="col-12 mt-6">
        <router-link :to="{name:'crm-deals', query: {boardId: board.board_id}}" class="text-black text-underline">
          <b>{{ board.board_title }}</b>
        </router-link>
      </div>
      <div class="flex gap-2 mt-2 stat-container pb-1">
        <div v-for="item in board.items" class="box stat-item p-4 text-center">
          <div class="text-2xl font-bold">
            <router-link :to="getRouteLink({ states: item.state })" class="text-decoration-underline text-black">
              {{ item.count | numberFilter }}
            </router-link>
          </div>
          <div>
            {{ item.sum | priceFilter }} ₽
          </div>
          <router-link :to="getRouteLink({ states: item.state })" class="text-sm text-gray-400">
            {{ item.state_title }}
          </router-link>
        </div>
      </div>
    </template>
  </div>
</template>
<script>

import {numberFilter, priceFilter} from "@/js/api/filters/filters";
import ApiWidgets from "@/js/api/Analytics/Widgets";
import _ from "lodash";
import {PeriodsEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "DashboardStatuses",
  filters: {
    priceFilter,
    numberFilter
  },
  props: {
    filter: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      data: [],
      debounce: _.debounce(this.getData, 300, {trailing: true}),
    }
  },
  mounted() {
    this.debounce();
  },
  methods: {
    async refresh() {
      this.debounce();
    },
    async getData() {
      this.data = await ApiWidgets.getBoardsStatistics(this.filter);
    },
    getRouteLink(query = {}) {
      const period = PeriodsEnum.from(this.filter.period.type).getFromAndToDate(this.filter.period.from, this.filter.period.to)
      query = {
        ...query,
        createdAt: `${period.from};${period.to}`,
      };
      if ((this.filter.managers.selected?.length ?? 0) !== 0) {
        query.managers = this.filter.managers.selected.join();
      }
      return {name: 'crm-deals', query};
    },
  },
}
</script>

<style lang="scss" scoped>
.stat-container {
  overflow-y: auto;

  .stat-item {
    max-width: 150px;
    min-width: 150px;
  }
}
</style>
