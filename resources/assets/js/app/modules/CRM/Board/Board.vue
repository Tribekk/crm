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
          <div class="leads-column-head" :class="stateStyle(state)">
            {{ state.title }}
            <div class="text-gray-500 font-light text-sm">
              {{ stateCount(state) }} заявок на
              <span v-tooltip="{content: priceFilter(stateSum(state)), trigger: 'hover'}">
                {{ stateSum(state) | humanPriceStringFilter }}
              </span>
            </div>
          </div>
          <div>
            <deals-column :deals="stateDeals(state)" @openDeal="openDeal"/>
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
      board: 'crm/currentBoard',
      isCurrentBoardLoaded: 'crm/isCurrentBoardLoaded',
      boards: 'crm/boards',
      deals: 'crm/deals',
    }),
    boardId() {
      return this.$route.params.id;
    },
  },
  mounted() {
  },
  created() {
    this.fillCurrentBoardId(this.boardId);
  },
  methods: {
    ...mapMutations({
      fillCurrentBoardId: 'crm/fillCurrentBoardId',
      fillCurrentDeal: 'crm/fillCurrentDeal',
      resetCurrentBoard: 'crm/resetCurrentBoard',
      resetCurrentDealHistory: 'crm/resetCurrentDealHistory',
    }),
    ...mapActions({
      loadDeals: 'crm/loadDeals',
    }),
    priceFilter,
    init() {
      this.fillCurrentBoardId(this.boardId);
      this.loadDeals(this.boardId).then(() => {
        if (this.$route.name === 'board-new-deal') {
          this.showAddDealModal();
        } else if (this.$route.query.dealId) {
          this.showDealModal();
        }
      })
    },
    stateStyle(state) {
      return 'leads-column-head__' + (state.color ?? 'blue');
    },
    stateDeals(state) {
      return this.deals.filter(deal => deal.state === state.id);
    },
    stateCount(state) {
      return this.deals.filter(deal => deal.state === state.id).length;
    },
    stateSum(state) {
      return this.deals.filter(deal => deal.state === state.id).reduce((sum, deal) => sum + parseInt(deal.sum, 10), 0);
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
    this.resetCurrentBoard();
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
.dashboard-title {
  text-align: left;
  margin: 0;
  padding: 0;
  font-weight: 600;
  color: rgb(38, 38, 38);
  font-size: 26px;
  line-height: 40px;
  letter-spacing: -0.3px;
}

.board-content {
  padding: 0;

  .content-wrapper {
    max-height: calc(100vh - 190px);
  }
}

.leads-column {
  display: flex;
  flex-direction: column;
  gap: 10px;
  width: 350px;
  min-width: 350px;

  .leads-column-head {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 50px;

    &__blue {
      border-bottom: 2px solid #00b2ff;
    }

    &__green {
      border-bottom: 2px solid green;
    }

    &__red {
      border-bottom: 2px solid #ff0c0c;
    }

    &__yellow {
      border-bottom: 2px solid #ffd91b;
    }

    &__yellow-light {
      border-bottom: 2px solid rgba(255, 217, 27, 0.4);
    }

    &__pink {
      border-bottom: 2px solid #f5dcd8;
    }

    &__purple {
      border-bottom: 2px solid #e3b9ec;
    }

    &__purple-light {
      border-bottom: 2px solid #d6d4f0;
    }

    &__orange {
      border-bottom: 2px solid #f0b0b0;
    }

    &__gray {
      border-bottom: 2px solid #bfbfbf;
    }
  }

  .leads-column-head-description {
    text-align: center;
    font-weight: 300;
    color: rgb(var(--color-gray-500));
    min-height: 60px;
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

