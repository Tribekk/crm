<template>
  <div class="content board-content">
    <div class="flex justify-space-between">
      <div>
        <h1 class="inline-block vertical-align-middle">{{ board.title }}</h1>
        <view-style class="inline-block vertical-align-middle" v-model="view" @change="style"/>
      </div>
      <div class="text-right">
        <yo-button
          @click="showAddDealModal"
          label="Добавить сделку"
        />
      </div>
    </div>
    <template v-if="isBoardLoaded">
      <template v-if="isDashboard">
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
      </template>
      <template v-else>
        <deals-table @openDeal="openDeal" />
      </template>
    </template>
  </div>
</template>

<script>

import {humanPriceStringFilter, priceFilter} from "@app/util/filters";
import DealsColumn from "@app/modules/CRM/Board/DealsColumn.vue";
import {mapActions, mapGetters, mapMutations} from "vuex";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import Deal from "../Deals/Deal.vue";
import ViewStyle from "@app/components/_ui/ViewStyle/ViewStyle.vue";
import DealsTable from "@app/modules/CRM/Board/DealsTable.vue";

export default {
  name: 'Board',
  components: {
    DealsTable,
    ViewStyle,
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
    isDashboard() {
      return this.view === 'dashboard';
    },
    isTable() {
      return this.view === 'table';
    },
  },
  data() {
    return {
      view: 'dashboard',
    };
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
    style(v) {
      this.view = v;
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

