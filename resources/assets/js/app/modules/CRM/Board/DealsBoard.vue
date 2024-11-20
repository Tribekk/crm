<template>
  <div>
    <div class="row form-group items-center">
      <div class="col-6">
        <input
          @change="searchFilterChange"
          v-model="searchFilter"
          class="form-control w-full box _md_small mr-2"
          type="text"
          autocomplete="off"
          placeholder="Быстрый поиск по наименованию сделки, компании, ИНН, КПП"
        >
      </div>
      <div class="col-6">
        <div class="flex justify-end items-center my-4">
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
      <div class="leads-list mt-2">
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

export default {
  name: 'DealsBoard',
  components: {
    YoDateRange, TableManagement,
    DealsColumn,
  },
  computed: {
    ...mapGetters({
      board: 'deals/board',
      deals: 'deals/deals',
    }),
    boardId() {
      return this.$route.params.id;
    },
  },
  data() {
    return {
      createdAtFilter: {
        from: moment(new Date()).add(-1, 'w').format('YYYY-MM-DD'),
        to: moment(new Date()).format('YYYY-MM-DD'),
      },
      onlyMyDealsFilter: true,
      searchFilter: null,
    };
  },
  async mounted() {
    this.init();
  },
  methods: {
    ...mapActions({
      loadDeals: 'deals/loadDealsForBoard',
    }),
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
      this.reload();
    },
    onlyMyDealsFilterChange(value) {
      this.onlyMyDealsFilter = !this.onlyMyDealsFilter;
      localStorage.setItem('crm.deals.onlyMyDealsFilter', this.onlyMyDealsFilter);
      this.reload();
    },
    searchFilterChange(value) {
      localStorage.setItem('crm.deals.searchFilter', this.searchFilter);
      this.reload();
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

