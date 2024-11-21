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
      <deals-board @add="showAddDealModal" v-if="isDashboard" />
      <deals-table @add="showAddDealModal" v-else />
    </template>
  </div>
</template>

<script>

import DealsColumn from "@app/modules/CRM/Board/DealsColumn.vue";
import {mapActions, mapGetters, mapMutations} from "vuex";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import Deal from "../Deals/Deal.vue";
import ViewStyle from "@app/components/_ui/ViewStyle/ViewStyle.vue";
import DealsTable from "@app/modules/CRM/Board/DealsTable.vue";
import DealsBoard from "@app/modules/CRM/Board/DealsBoard.vue";

export default {
  name: 'Board',
  components: {
    DealsBoard,
    DealsTable,
    ViewStyle,
    Deal,
    DealsColumn,
    Modal,
  },
  computed: {
    ...mapGetters({
      board: 'deals/board',
      isBoardLoaded: 'deals/isBoardLoaded',
      deals: 'deals/deals',
    }),
    isDashboard() {
      return this.view === 'dashboard';
    },
    isTable() {
      return this.view === 'table';
    },
    boardId() {
      return this.$route.params.id;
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
    }),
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
        this.loadBoard(this.boardId)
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
</style>

