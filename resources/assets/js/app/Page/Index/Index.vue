<template>
  <div class="content">

    <div
      class="content-wrapper"
    >
      <div class="page-body-wrapper">
        <div class="mt-2 agent-index-page">
          <div class="index-left-column">
            <agent-bids/>
            <active-bids/>
          </div>
          <div
            class="index-right-column"
          >
            <analytic v-if="!isClient"/>
            <div v-if="news.length > 0" class="news_block">
              <div class="news-show">
                <div
                  @click="openNews(news[0].id)"
                  class="news-show_image"
                  :style="'background-image: url(' + news[0].banners['256x256'].path + ')'"
                >

                </div>
              </div>
              <div class="news-list">
                <template v-for="(newsItem) in news">
                  <div
                    @click="openNews(newsItem.id)"
                    :key="newsItem.id"
                    class="news-item-wrapper"
                  >
                    <div
                      :style="'background-image: url(' + newsItem.banners['256x256'].path + ')'"
                      class="news-item __half"
                    >
                    </div>
                  </div>
                </template>
              </div>
            </div>
            <show-news-modal
              :news="news"
              ref="showNewsModal"
            />
            <router-link :to="{name:'wallet-index'}" class="partner-banner">
              <img src="@/images/Онкологика.jpg">
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import { BidStatusesEnum } from "@/js/api/Enums/BidStatusesEnum";
import ApiNewsService from "@/js/api/NewsService";
import ActiveBids from "@app/Page/Index/components/ActiveBids.vue";
import AgentBids from "@app/Page/Index/components/AgentBids.vue";
import Analytic from "@app/Page/Index/components/Analystic.vue";
import ShowNewsModal from "@app/modules/Base/News/Show/Modal.vue";
import {mapGetters} from "vuex";

export default {
  name: 'Index',
  components: {
    ShowNewsModal,
    Analytic,
    ActiveBids,
    AgentBids
  },
  data() {
    return {
      news: [],
    };
  },
  mounted() {
    this.loadActualNews();
  },
  computed: {
    ...mapGetters(['domain']),
    isClient() {
      return this.$store.getters['user/isClient'];
    },
  },
  methods: {
    async loadActualNews() {
      await ApiNewsService.actual()
        .then(result => {
          this.news = result.items
        })
    },

    openNews(id) {
      this.$refs.showNewsModal.show(id);
    },
    /**
     * Вывести наименование статуса
     */
    bidStatusesTitle(statusId) {
      const status = Object.values(BidStatusesEnum).find(item => item.id === parseInt(statusId, 10));
      return status === undefined ? 'Не допущена' : status.title;
    },
  }
};
</script>

<style lang="scss" scoped>

</style>
