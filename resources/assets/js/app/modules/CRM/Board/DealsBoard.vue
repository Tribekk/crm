<template>
  <div>
    <div class="row form-group items-center my-4">
      <div class="col-6">
        <div class="flex justify-space-between items-center">
          <input
            v-model="searchFilter"
            autocomplete="off"
            class="form-control w-full box _md_small mr-2"
            placeholder="Быстрый поиск по наименованию сделки, компании, ИНН, КПП"
            type="text"
            @input="searchFilterChange"
          >
          <yo-button
            :disabled="!searchFilter"
            class="btn btn-sm mr-4"
            label="Очистить"
            @click="searchFilterClear"
          />
        </div>
      </div>
      <div class="col-6">
        <div class="flex justify-end items-center">
          <yo-button
            :class="{'btn-primary':onlyMyDealsFilter}"
            class="btn btn-sm mr-4"
            label="Только мои сделки"
            @click="onlyMyDealsFilterChange"
          />
          <date-range
            v-model="createdAtFilter"
            format="DD.MM.YYYY"
            placeholder="дд.мм.гггг"
            @input="createdAtFilterChange"
            position-from="right"
            position-to="right"
          />
        </div>
      </div>
    </div>
    <div v-if="!loading" class="content-wrapper overflow-x-auto mt-6">
      <div v-if="isEmpty" class="alert alert-secondary">
        Не найдено ни одной сделки для заданных параметров фильтрации. Вы можете
        <yo-button
          class="btn btn-sm mx-2"
          label="добавить новую сделку"
          @click="$emit('add')"
        />
        или
        <yo-button
          class="btn btn-sm mx-2"
          label="очистить фильтр"
          @click="clearFilter"
        />
      </div>
      <div v-else class="leads-list mt-2 scroll-top">
        <div class="flex gap-5">
          <deals-column
            v-for="dealsByState in dealsGroupByState"
            :key="dealsByState.state.id"
            :value="dealsByState"
            @openDeal="openDeal"
            @scroll="scroll"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import DealsColumn from "@app/modules/CRM/Board/DealsColumn.vue";
import {mapActions, mapGetters} from "vuex";
import TableManagement from "@app/components/_ui/TableManagement/TableManagement.vue";
import DateRange from "@app/components/_ui/DateRange.vue";
import moment from "moment/moment";
import _ from "lodash";

export default {
  name: 'DealsBoard',
  components: {
    DateRange,
    TableManagement,
    DealsColumn,
  },
  computed: {
    ...mapGetters({
      board: 'deals/board',
      dealsGroupByState: 'deals/dealsGroupByState',
    }),
    boardId() {
      return this.$route.params.id;
    },
    isEmpty() {
      return !this.loading && this.dealsGroupByState.length === 0;
    },
  },
  data() {
    return {
      loading: false,
      createdAtFilter: {
        from: null,
        to: null,
      },
      onlyMyDealsFilter: false,
      searchFilter: null,
      debounce: _.debounce(this.reload, 300, {trailing: true}),
      stateLoading: {},
    };
  },
  async mounted() {
    this.init();
  },
  methods: {
    ...mapActions({
      loadDeals: 'deals/loadDealsForBoard',
      loadDealsForState: 'deals/loadDealsForState',
    }),
    async scroll(item) {
      if (this.stateLoading[item.state.id]) return
      this.stateLoading[item.state.id] = true
      await this.loadDealsForState({
        state: item.state.id,
        cursor: item.next,
        boardId: this.boardId,
        filter: {
          createdAt: this.createdAtFilter,
          onlyMy: this.onlyMyDealsFilter,
          search: this.searchFilter,
        }
      })
      this.stateLoading[item.state.id] = false
    },
    clearFilter() {
      this.createdAtFilter = {
        from: null,
        to: null,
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
      this.reload();
    },
    openDeal(dealId) {
      this.$router.push({name: 'crm-deal', params: {id: dealId}})
    },
    async reload() {
      this.$loader.show()
      this.loading = true;
      await this.loadDeals({
        boardId: this.boardId,
        filter: {
          createdAt: this.createdAtFilter,
          onlyMy: this.onlyMyDealsFilter,
          search: this.searchFilter,
        }
      });
      this.loading = false;
      this.$loader.hide()

      this.stateLoading = {};
      Object.keys(this.dealsGroupByState).forEach(key => {
        this.stateLoading[key] = false;
      })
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

<style lang="scss" scoped>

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

