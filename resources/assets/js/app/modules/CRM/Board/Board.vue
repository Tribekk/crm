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
        v-if="isCurrentBoardLoaded"
        class="leads-list mt-2"
      >
        <div v-for="state in board.states" class="flex leads-column">
          <div>
            <deals-column
              @openDeal="openDeal"
              :state="state"
            />
          </div>
        </div>
      </div>
    </div>
    <modal
      @hide="hideDeal"
      :clickOutside="false"
      :leftClose="true"
      ref="dealModal"
      position="right"
      size="full"
      class="no-padding"
    >
      <template v-slot:body>
        <deal/>
      </template>
    </modal>
  </div>
</template>

<script>

import {humanPriceStringFilter, priceFilter} from "@app/util/filters";
import DealsColumn from "@app/modules/CRM/Board/DealsColumn.vue";
import {mapGetters, mapMutations, mapActions} from "vuex";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import Deal from "../Deals/Deal.vue";
import {register as registerCrmStore, unregister as unregisterCrmStore} from "@app/store/crm";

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
      board: 'crm/board',
      isCurrentBoardLoaded: 'crm/isCurrentBoardLoaded',
      deals: 'crm/deals',
    }),
    boardId() {
      return this.$route.params.id;
    },
  },
  mounted() {
  },
  methods: {
    ...mapMutations({
      fillCurrentBoardId: 'crm/fillCurrentBoardId',
      fillCurrentDeal: 'crm/fillCurrentDeal',
      resetCurrentBoard: 'crm/resetCurrentBoard',
      resetCurrentDealHistory: 'crm/resetCurrentDealHistory',
    }),
    ...mapActions({
      loadBoard: 'crm/loadBoard',
      loadDeals: 'crm/loadDeals',
    }),
    priceFilter,
    async init() {
      registerCrmStore(this.$store)

      await this.loadBoard(this.boardId)

      this.loadDeals(this.boardId).then(() => {
        if (this.$route.name === 'board-new-deal') {
          this.showAddDealModal();
        } else if (this.$route.query.dealId) {
          this.showDealModal();
        }
      })
    },
    openDeal(dealId) {
      this.showDealModal()
      this.$router.push({name: 'board', query: {dealId: dealId}})
    },
    showDealModal() {
      this.$refs.dealModal.show();
    },
    hideDeal() {
      this.$router.push({name: 'board'})
      this.resetCurrentDealHistory();
    },
    showAddDealModal() {
      const deal = {
        title: null,
        state: this.board.states[0].id,
        sum: null,
        board: {id: this.board.id},
        company: {
          entity: {
            fullName: null,
            inn: null,
            ogrn: null,
          },
        },
        responsibleUser: {id: null},
      }
      this.fillCurrentDeal(deal);
      this.showDealModal();
      if (this.$route.name !== 'board-new-deal') {
        this.$router.push({name: 'board-new-deal'});
      }
    },
  },
  beforeDestroy() {
    unregisterCrmStore(this.$store)
    // this.resetCurrentBoard();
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

    .leads-column {
      width: 100%;
      min-width: 100%;
    }
  }
}
</style>

