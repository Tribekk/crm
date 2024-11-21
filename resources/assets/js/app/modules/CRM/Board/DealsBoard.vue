<template>
  <div>
    <div class="row form-group items-center my-4">
      <div class="col-6">
        <div class="flex justify-space-between items-center">
          <input
            @input="searchFilterChange"
            v-model="searchFilter"
            class="form-control w-full box _md_small mr-2"
            type="text"
            autocomplete="off"
            placeholder="Быстрый поиск по наименованию сделки, компании, ИНН, КПП"
          >
          <yo-button
            @click="searchFilterClear"
            class="btn btn-sm mr-4"
            label="Очистить"
            :disabled="!searchFilter"
          />
        </div>
      </div>
      <div class="col-6">
        <div class="flex justify-end items-center">
          <yo-button
            @click="onlyMyDealsFilterChange"
            :class="{'btn-primary':onlyMyDealsFilter}"
            class="btn btn-sm mr-4"
            label="Только мои сделки"
          />
          <yo-date-range
            @input="createdAtFilterChange"
            v-model="createdAtFilter"
            format="DD.MM.YYYY"
            placeholder="дд.мм.гггг"
          />
        </div>
      </div>
    </div>
    <div class="content-wrapper overflow-x-auto mt-6">
      <div class="alert alert-secondary" v-if="isEmpty">
        Не найдено ни одной сделки для заданных параметров фильтрации. Вы можете
        <yo-button
          @click="$emit('add')"
          class="btn btn-sm mx-2"
          label="добавить новую сделку"
        />
        или
        <yo-button
          @click="filterClear"
          class="btn btn-sm mx-2"
          label="очистить фильтр"
        />
      </div>
      <div v-else class="leads-list mt-2">
        <deals-column
          v-for="state in board.states"
          @openDeal="openDeal"
          :state="state"
          :key="state.id"
        />
      </div>
    </div>
  </div>
</template>

<script>

import DealsColumn from "@app/modules/CRM/Board/DealsColumn.vue";
import {mapActions, mapGetters} from "vuex";
import TableManagement from "@app/components/_ui/TableManagement/TableManagement.vue";
import YoDateRange from "@app/components/_ui/YoDateRange.vue";
import moment from "moment/moment";
import _ from "lodash";

export default {
  name: 'DealsBoard',
  components: {
    YoDateRange,
    TableManagement,
    DealsColumn,
  },
  computed: {
    ...mapGetters({
      board: 'deals/board',
      deals: 'deals/deals',
      boardDeals: 'deals/deals',
    }),
    boardId() {
      return this.$route.params.id;
    },
    isEmpty() {
      return this.boardDeals.length === 0;
    },
  },
  data() {
    return {
      createdAtFilter: {
        from: moment(new Date()).add(-1, 'w').format('YYYY-MM-DD'),
        to: moment(new Date()).format('YYYY-MM-DD'),
      },
      onlyMyDealsFilter: false,
      searchFilter: null,
      debounce: null,
    };
  },
  async mounted() {
    this.init();
    this.debounce = _.debounce(this.reload, 300, {trailing: true});
  },
  methods: {
    ...mapActions({
      loadDeals: 'deals/loadDealsForBoard',
    }),
    filterClear() {
      this.createdAtFilter = {
        from: moment(new Date()).add(-1, 'w').format('YYYY-MM-DD'),
        to: moment(new Date()).format('YYYY-MM-DD'),
      };
      this.onlyMyDealsFilter = false;
      this.searchFilter = null;
      this.reload();
      localStorage.removeItem('crm.deals.createdAtFilter');
      localStorage.removeItem('crm.deals.onlyMyDealsFilter');
      localStorage.removeItem('crm.deals.searchFilter');
    },
    init() {
      if (localStorage.getItem('crm.deals.createdAtFilter')) {
        this.createdAtFilter = JSON.parse(localStorage.getItem('crm.deals.createdAtFilter'));
      }
      if (localStorage.getItem('crm.deals.onlyMyDealsFilter')) {
        this.onlyMyDealsFilter = localStorage.getItem('crm.deals.onlyMyDealsFilter') === 'true';
      }
      if (localStorage.getItem('crm.deals.searchFilter')) {
        this.searchFilter = localStorage.getItem('crm.deals.searchFilter');
      }
      this.reload();
    },
    openDeal(dealId) {
      this.$router.push({name: 'crm-deal', params: {id: dealId}})
    },
    reload() {
      this.loadDeals({
        boardId: this.boardId,
        filter: {
          createdAt: this.createdAtFilter,
          onlyMy: this.onlyMyDealsFilter,
          search: this.searchFilter,
        }
      });
    },
    createdAtFilterChange(value) {
      localStorage.setItem('crm.deals.createdAtFilter', JSON.stringify(value));
      this.debounce();
    },
    onlyMyDealsFilterChange(value) {
      this.onlyMyDealsFilter = !this.onlyMyDealsFilter;
      localStorage.setItem('crm.deals.onlyMyDealsFilter', this.onlyMyDealsFilter);
      this.debounce();
    },
    searchFilterChange() {
      localStorage.setItem('crm.deals.searchFilter', this.searchFilter);
      this.debounce();
    },
    searchFilterClear() {
      this.searchFilter = null;
      localStorage.removeItem('crm.deals.searchFilter');
      this.loadDeals();
    },
  },
  watch: {
    'boardId': {
      immediate: true,
      handler() {
        this.init();
      },
    }
  }
};
</script>

<style scoped lang="scss">

.leads-list {
  display: flex;
  gap: 20px;
}

@media (max-width: 480px) {
  .leads-list {
    overflow-x: scroll;
  }
}
</style>

