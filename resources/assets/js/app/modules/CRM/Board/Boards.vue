<template>
  <div class="content">
    <div class="page-head-card full-width__outer">
      <div class="full-width__inner">
        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <div class="create-bid-dashboard-card">
              <h1 class="create-bid-dashboard-title">
                Воронки
              </h1>
            </div>
          </div>
        </div>
        <div class="mt-5">
          <router-link
            v-for="board in crmBoards"
            :to="{name:'crm-deal-board', params: {id: board.id}}"
            class="box mt-4 py-4 px-8 cursor-pointer"
            tag="div"
            :key="board.id"
          >
            <h2 class="font-medium text-base mr-auto">{{ board.title }}</h2>
          </router-link>
        </div>
      </div>
    </div>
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
  name: 'Boards',
  computed: {
    ...mapGetters({
      crmBoards: 'crmBoards',
    }),
  },
};
</script>
