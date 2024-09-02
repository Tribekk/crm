<template>
  <div class="content board-content">
    <div class="text-right">
      <yo-button
        @click="showAddDealModal"
        label="Добавить сделку"
      />
    </div>
    <div class="content-wrapper overflow-x-auto mt-6">
      <div
        v-if="isBoardLoaded"
        class="leads-list mt-2"
      >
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

import {humanPriceStringFilter, priceFilter} from "@app/util/filters";
import DealsColumn from "@app/modules/CRM/Board/DealsColumn.vue";
import {mapGetters, mapMutations, mapActions} from "vuex";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import Deal from "../Deals/Deal.vue";

export default {
  name: 'Board',
  components: {
    Deal,
    DealsColumn,
    Modal,
  },
  filters: {
    humanPriceStringFilter
  },
  computed: {
    ...mapGetters({
      board: 'deals/board',
      isBoardLoaded: 'deals/isBoardLoaded',
      deals: 'deals/deals',
    }),
    boardId() {
      return this.$route.params.id;
    },
  },
  methods: {
    ...mapMutations({
      resetStore: 'deals/reset',
    }),
    ...mapActions({
      loadBoard: 'deals/loadBoard',
      loadDeals: 'deals/loadDealsForBoard',
    }),
    priceFilter,
    async init() {
      await this.loadBoard(this.boardId)
      await this.loadDeals(this.boardId)
    },
    openDeal(dealId) {
      this.$router.push({name: 'crm-deal', params: {id: dealId}})
    },
    showAddDealModal() {
      this.$router.push({name: 'crm-new-deal', params: {boardId: String(this.boardId)}})
    },
  },
  beforeDestroy() {
    this.resetStore()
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
.board-content {
  padding: 0;

  .content-wrapper {
    max-height: calc(100vh - 190px);
  }
}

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

