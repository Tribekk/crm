<template>
  <div class="content">
    <div class="flex justify-space-between mb-4">
      <div>
        <h1 class="inline-block vertical-align-middle">Финансово консалтинговый центр</h1>
      </div>
    </div>
    <div class="row form-group items-center my-4">
      <div class="col-12">
        <div class="flex justify-end items-center">
          <yo-button
            @click="onlyMyDealsFilterChange"
            :class="{'btn-primary':onlyMyDealsFilter}"
            class="btn btn-sm mr-4"
            label="Только мои сделки"
            :disabled="loading"
          />
          <yo-date-range
            @input="filterChange"
            v-model="filter"
            format="DD.MM.YYYY"
            placeholder="дд.мм.гггг"
            :disabled="loading"
          />
        </div>
      </div>
    </div>
    <div class="row form-group items-center my-4">
      <template v-for="board in boards">
        <div class="col-12 mt-6">
          <router-link :to="{name:'crm-deal-board', params: {id: board.id}}" class="text-xl text-black text-underline">
            <b>
              {{ board.title }}
            </b>
          </router-link>
        </div>
        <div class="flex gap-2 mt-2 stat-container pb-1">
          <div v-for="state in board.states" class="box stat-item p-4 text-center">
            <div class="text-3xl font-bold mt-4">
              {{ getStat(board.id, state.id).count | numberFilter }}
            </div>
            <div class="mt-1">
              {{ getStat(board.id, state.id).sum | priceFilter }} ₽
            </div>
            <div class="text-sm text-gray-400 mt-4">
              {{ state.title }}
            </div>
          </div>
        </div>
      </template>
    </div>
  </div>
</template>
<script>

import { numberFilter, priceFilter } from "@app/util/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import ApiAnalytics from "@/js/api/Analytics/Analytics";
import moment from "moment";
import CrmService from "@/js/api/CRM/CrmService";
import YoDateRange from "@app/components/_ui/YoDateRange.vue";

export default {
  name: "Index",
  components: {YoDateRange, SmartFilter, YoNumberItemsPerPage, YoPagination, LineLoader},
  filters: {
    priceFilter,
    numberFilter
  },
  data() {
    return {
      filter: {
        from: moment(new Date()).add(-1, 'w').format('YYYY-MM-DD'),
        to: moment(new Date()).format('YYYY-MM-DD'),
      },
      onlyMyDealsFilter: true,
      boards: [],
      boardsStat: [],
      boardsLoading: false,
    }
  },
  mounted() {
    if (localStorage.getItem('crm.desktop.filter')) {
      this.filter = JSON.parse(localStorage.getItem('crm.desktop.filter'));
    }
    if (localStorage.getItem('crm.desktop.onlyMyDealsFilter')) {
      this.onlyMyDealsFilter = localStorage.getItem('crm.desktop.onlyMyDealsFilter') === 'true';
    }
    this.getBoardsStat();
    this.getAllStates();
  },
  computed: {
    loading() {
      return this.boardsLoading;
    },
  },
  methods: {
    async getBoardsStat() {
      this.boardsLoading = true;
      this.boardsStat = await ApiAnalytics.getBoardsStat({
        ...this.filter,
        onlyMy: this.onlyMyDealsFilter,
      });
      this.boardsLoading = false;
    },
    async getAllStates() {
      this.boards = await CrmService.getBoardsVerbose();
    },
    getStat(boardId, stateId) {
      return this.boardsStat.find(stat => stat.board_id === boardId && stat.state === stateId) ?? {
        count: 0, sum: 0
      };
    },
    onlyMyDealsFilterChange() {
      this.onlyMyDealsFilter = !this.onlyMyDealsFilter;
      localStorage.setItem('crm.desktop.onlyMyDealsFilter', this.onlyMyDealsFilter);
      this.getBoardsStat();
    },
    filterChange(value) {
      if (!this.filter.from) {
        this.filter = { ...this.filter, from: moment(new Date()).add(-1, 'w').format('YYYY-MM-DD') };
      }
      if (!this.filter.to) {
        this.filter = { ...this.filter, to: moment(new Date()).format('YYYY-MM-DD') };
      }
      localStorage.setItem('crm.desktop.filter', JSON.stringify(value));
      this.getBoardsStat();
    },
  },
}
</script>

<style scoped lang="scss">
.stat-container {
  overflow-y: auto;
  .stat-item {
    min-width: 200px;
  }
}
</style>
