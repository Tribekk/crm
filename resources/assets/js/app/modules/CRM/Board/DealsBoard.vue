<template>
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

<script>

import DealsColumn from "@app/modules/CRM/Board/DealsColumn.vue";
import {mapActions, mapGetters, mapMutations} from "vuex";

export default {
  name: 'DealsBoard',
  components: {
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
      view: 'dashboard',
    };
  },
  methods: {
    ...mapActions({
      loadDeals: 'deals/loadDealsForBoard',
    }),
    openDeal(dealId) {
      this.$router.push({name: 'crm-deal', params: {id: dealId}})
    },
  },
  watch: {
    'boardId': {
      immediate: true,
      handler() {
        this.loadDeals(this.boardId)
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

