<template>
  <div class="row form-group items-center my-4">
    <template v-for="board in boards">
      <div class="col-12 mt-6">
        <router-link
          :to="{name:'crm-deal-board', params: {id: board.id}}"
          class="text-xl text-black text-underline"
        >
          <b>{{ board.title }}</b>
        </router-link>
      </div>
      <div class="flex gap-2 mt-2 stat-container pb-1">
        <div v-for="state in board.states" class="box stat-item p-4 text-center">
          <div class="text-2xl font-bold">
            {{ getStat(board.id, state.id).count | numberFilter }}
          </div>
          <div>
            {{ getStat(board.id, state.id).sum | priceFilter }} ₽
          </div>
          <router-link
            :to="getRouteLink({states: state.id})"
            class="text-sm text-gray-400"
          >
            {{ state.title }}
          </router-link>
        </div>
      </div>
    </template>
  </div>
</template>
<script>

import {numberFilter, priceFilter} from "@app/util/filters";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import CrmService from "@/js/api/CRM/CrmService";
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
      boards: [],
      boardsStat: [],
      boardsStatDebounce: _.debounce(this.getBoardsStat, 300, {trailing: true}),
    }
  },
  mounted() {
    this.boardsStatDebounce();
    this.getAllStates();
  },
  methods: {
    async refresh() {
      this.boardsStatDebounce();
    },
    async getBoardsStat() {
      this.boardsStat = await ApiAnalytics.getBoardsStat(this.filter);
    },
    async getAllStates() {
      this.boards = await CrmService.getBoardsVerbose();
    },
    getStat(boardId, stateId) {
      return this.boardsStat.find(stat => stat.board_id === boardId && stat.state === stateId) ?? {
        count: 0, sum: 0
      };
    },
    getRouteLink(query = {}) {
      const period = PeriodsEnum.from(this.filter.period.type);
      query = {
        ...query,
        ...period.getFromAndToDate(this.filter.period.from, this.filter.period.to)
      };
      if ((this.filter.managers.selected?.length ?? 0) !== 0) {
        query.managers = this.filter.managers.selected.join();
      }
      return {name: 'crm-deals', query};
    },
  },
}
</script>

<style scoped lang="scss">
.stat-container {
  overflow-y: auto;

  .stat-item {
    max-width: 150px;
    min-width: 150px;
  }
}
</style>
