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
          <span class="border-r pr-3 mr-2">
            <user-select
              @input="filterChange"
              v-model="filter.managers"
              :disabled="loading"
            />
          </span>
          <date-awesome-range
            @input="filterChange"
            v-model="filter.period"
            format="dd.mm.yy"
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
import DateRange from "@app/components/_ui/DateRange.vue";
import DateAwesomeRange from "@app/components/_ui/DateAwesomeRange.vue";
import _ from "lodash";
import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import UserSelect from "@app/components/_ui/UserSelect.vue";

export default {
  name: "Index",
  components: {UserSelect, DateAwesomeRange, DateRange, SmartFilter, YoNumberItemsPerPage, YoPagination, LineLoader},
  filters: {
    priceFilter,
    numberFilter
  },
  data() {
    return {
      filter: {
        period: {
          from: moment(new Date()).add(-1, 'd').format('YYYY-MM-DD'),
          to: moment(new Date()).format('YYYY-MM-DD'),
          type: PeriodsEnum.TODAY.id,
        },
        managers: [],
      },
      boards: [],
      boardsStat: [],
      boardsStatDebounce: _.debounce(this.getBoardsStat, 300, {trailing: true}),
      boardsStatLoading: false,
    }
  },
  mounted() {
    if (localStorage.getItem('crm.desktop.filter')) {
      this.filter = JSON.parse(localStorage.getItem('crm.desktop.filter'));
    }
    this.boardsStatDebounce();
    this.getAllStates();
  },
  computed: {
    loading() {
      return this.boardsStatLoading;
    },
  },
  methods: {
    async getBoardsStat() {
      this.boardsStatLoading = true;
      this.boardsStat = await ApiAnalytics.getBoardsStat(this.filter);
      this.boardsStatLoading = false;
    },
    async getAllStates() {
      this.boards = await CrmService.getBoardsVerbose();
    },
    getStat(boardId, stateId) {
      return this.boardsStat.find(stat => stat.board_id === boardId && stat.state === stateId) ?? {
        count: 0, sum: 0
      };
    },
    filterChange() {
      localStorage.setItem('crm.desktop.filter', JSON.stringify(this.filter));
      this.boardsStatDebounce();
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
