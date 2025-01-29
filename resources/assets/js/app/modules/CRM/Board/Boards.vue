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
            :key="board.id"
            :to="{name:'crm-deal-board', params: {id: board.id}}"
            class="box mt-4 py-4 px-8 cursor-pointer"
            tag="div"
          >
            <h2 class="font-medium text-base mr-auto">{{ board.title }}</h2>
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import {mapGetters} from "vuex";

export default {
  name: 'Boards',
  computed: {
    ...mapGetters({
      crmBoards: 'crmBoards',
    }),
  },
};
</script>
