<template>
  <div>
    <div class="flex justify-end items-center my-4">
      <yo-date-range
        @input="createdAtFilterChange"
        v-model="createdAtFilter"
        format="DD.MM.YYYY"
        placeholder="дд.мм.гггг"
      />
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
    };
  },
  async mounted() {
    if (localStorage.getItem('crm.deals.createdAtFilter')) {
      this.createdAtFilter = JSON.parse(localStorage.getItem('crm.deals.createdAtFilter'));
    }
  },
  methods: {
    ...mapActions({
      loadDeals: 'deals/loadDealsForBoard',
    }),
    openDeal(dealId) {
      this.$router.push({name: 'crm-deal', params: {id: dealId}})
    },
    createdAtFilterChange(value) {
      localStorage.setItem('crm.deals.createdAtFilter', JSON.stringify(value));
      this.loadDeals({ boardId: this.boardId, filter: {createdAt: this.createdAtFilter} })
    },
  },
  watch: {
    'boardId': {
      immediate: true,
      handler() {
        this.loadDeals({ boardId: this.boardId, filter: {createdAt: this.createdAtFilter} })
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

