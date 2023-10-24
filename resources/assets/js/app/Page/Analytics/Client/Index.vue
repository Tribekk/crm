<template>
  <div class="content">
    <div class="">
      <div class="page-body-wrapper">
        <ul class="nav nav-tabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button
              @click="section=0"
              :class="{active:section===0}"
              class="nav-link w-full py-2 cursor-pointer"
              type="button"
              role="tab"
              aria-selected="true"
            >
              Заработок
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button
              @click="section=1"
              :class="{active:section===1}"
              class="nav-link w-full py-2 cursor-pointer"
              type="button"
              role="tab"
            >
              Аналитика по банкам
            </button>
          </li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane p-5 active" role="tabpanel">
            <client-analytic-profit
              v-if="section===0"
            />
            <client-analytic-by-bank
              v-if="section===1"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import ClientAnalyticProfit from "@app/Page/Analytics/_components/Tabs/ClientAnalyticProfit.vue";
import ClientAnalyticByBank from "@app/Page/Analytics/_components/Tabs/ClientAnalyticByBank.vue";

export default {
  name: 'Index',
  components: {ClientAnalyticByBank, ClientAnalyticProfit},
  data() {
    return {
      section: 0
    }
  }

};
</script>

<style lang="scss" scoped>

</style>
