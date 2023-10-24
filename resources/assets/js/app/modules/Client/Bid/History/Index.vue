<template>
  <div class="content-wrapper">
    <template v-if="history">
      <ul class="nav nav-tabs" role="tablist">
        <li
          class="nav-item"
          role="presentation"
        >
          <div
            @click="showHistory"
            :class="{active: showComponentHistory}"
            class="nav-link"
            role="presentation"
          >
            История
          </div>
        </li>
        <li
          class="nav-item"
          role="presentation"
        >
          <div
            @click="showScoring"
            :class="{active: showComponentScoring}"
            class="nav-link"
            role="presentation"
          >
            Скоринг
          </div>
        </li>
        <li
          class="nav-item"
          role="presentation"
        >
          <div
            @click="showAutoOffer"
            :class="{active: showComponentAutoOffer}"
            class="nav-link"
            role="presentation"
          >
            Автопредложение
          </div>
        </li>
      </ul>
      <div class="tab-content w-full border-l border-r border-b">
        <div class="tab-pane p-5 active" role="tabpanel">
          <section-history
            v-show="showComponentHistory"
            :bankHistory=history.history
          />
          <section-scoring
            v-show="showComponentScoring"
            :factors_list="history.titleList"
            :history="history.prescoringHistory"
          />
          <section-auto-offer-result
            v-show="showComponentAutoOffer"
            :autoOfferResult="history.autoOfferResult"
          />
        </div>
      </div>
    </template>
    <template v-else>
      <div class="title text-center">История недоступна</div>
    </template>
  </div>
</template>

<script>

import ApiBidService from "@/js/api/BidService";

const sectionHistory = () => import('./sectionHistory.vue');
const sectionScoring = () => import('./sectionScoring.vue');
const sectionAutoOfferResult = () => import('./sectionAutoOfferResult.vue');
export default {
  name: 'ComponentHistory',
  components: {
    sectionHistory,
    sectionScoring,
    sectionAutoOfferResult,
  },
  data() {
    return {

      showComponentHistory: true,
      showComponentScoring: false,
      showComponentAutoOffer: false,
      history: null,
    };
  },
  methods: {
    async loadBidHistoryYoRobot() {
      this.$loader.show();
      this.loading = true;
      const result = await ApiBidService.getBidHistoryYoRobot(this.$route.params.id);
      if (result) {
        this.history = result.data;
      }
      this.loading = false;
      this.$loader.hide();
    },
    showHistory() {
      this.showComponentAutoOffer = false;
      this.showComponentScoring = false;
      this.showComponentHistory = true;
    },
    showScoring() {
      this.showComponentAutoOffer = false;
      this.showComponentHistory = false;
      this.showComponentScoring = true;
    },
    showAutoOffer() {
      this.showComponentHistory = false;
      this.showComponentScoring = false;
      this.showComponentAutoOffer = true;
    },
  },
  created() {
    this.loadBidHistoryYoRobot()
  }
};
</script>

<style scoped lang="scss">
.tags-filter {
  display: flex;
  padding: 10px;
  justify-content: space-evenly;
  margin-top: 20px;
  @media (max-width: 480px) {
    margin: 10px;
  }

  :hover {
    cursor: pointer;
  }
}

.title {
  padding: 10px;
}

.tags-filter {
  display: flex;
  padding: 10px;
}

.tags-filter .tag-filter._checked .title {
  background-color: var(--color-menu-active-link-background) !important;
}
</style>
