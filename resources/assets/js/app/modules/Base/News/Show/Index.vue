<template>
  <div v-if="showNews && news" class="news-page">
    <div class="news-wrapper">
      <div v-if="activeNews" class="news-stories">
        <div
          class="background-noise"
          :style="'background-image: url(' + activeNews.banners.background.path + ');'"
        />
        <div
          v-click-outside="hide" class="news-content"
          :style="'background-image: url(' + activeNews.banners.background.path + ');'"
        >
          <div class="news-head">
            <div class="news-head__timeline">
              <div
                :style="'width:'+timelinePercent+'%'"
                class="timeline-progressbar"
              >
              </div>
            </div>

            <div @click="hide" class="news-head__close">
              <svg-x
                height="18"
                width="18"
              />
            </div>

          </div>
        </div>
      </div>
      <div v-else class="news-stories">
        <div class="news-not-found">
          Новость {{ routeNewsId }} не найдена
          <button @click="hide" class="btn btn-primary mt-4">
            Закрыть
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import ApiNewsService from "@/js/api/NewsService";
import vClickOutside from 'v-click-outside';
import SvgX from "@app/components/svg/SvgX.vue";

export default {
  name: 'Index',
  components: {SvgX},
  directives: {
    clickOutside: vClickOutside.directive,
  },
  data() {
    return {
      showNews: false,
      news: null,
      routeNewsId: null,
      activeNews: null,
      activeNewsIndex: null,
      timelinePercent: 0,
      timelineInterval: null,
      timelineTimer: null,
    }
  },
  async created() {
    this.loadActualNews()
  },
  methods: {
    hide() {
      clearInterval(this.timelineInterval);
      this.timelineInterval = null
      this.timelineTimer = null
      this.showNews = false;
      this.$router.push({name: 'index'});
    },
    resetNews() {
      this.timelinePercent = 0;
      this.activeNews = this.news[this.activeNewsIndex];
      const delay = 10000;
      this.timelineTimer = setTimeout(() => {
        if (this.showNews) {
          this.changeNews()
        }
      }, delay)
      this.timelineInterval = setInterval(() => {
        this.timelinePercent++;
      }, 100)
    },
    changeNews() {
      clearInterval(this.timelineInterval);
      if (this.activeNewsIndex === this.news.length - 1) {
        this.hide();
      }
      this.activeNewsIndex++;
      this.resetNews();

    },
    async loadActualNews() {
      await ApiNewsService.actual()
        .then(result => {
          this.news = result.items

          this.showNews = true;
          this.routeNewsId = parseInt(this.$route.params.id);

          this.activeNewsIndex = this.news.findIndex(item => {
            return item.id === this.routeNewsId
          })
          if (this.activeNewsIndex === -1) {
            this.activeNewsIndex = 0;
          }
          this.resetNews();
        })
    },
  }
};
</script>

<style lang="scss" scoped>

@media (min-width: 480px) {
  .fade-enter-active, .fade-leave-active {
    transition: opacity .3s;

    .news-wrapper {
      transition: all .3s;
    }
  }

  .fade-enter, .fade-leave-to {
    opacity: 0;

    .news-wrapper {
      transform: translate(0, -100%);
    }
  }
}


.news-page {
  background-color: rgba(0, 0, 0, 0.7);
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  width: 100%;
  height: 100%;
  display: block;
  z-index: 70000;
  padding: 1.75rem;

  .news-wrapper {
    display: flex;
    flex-direction: row;
    overflow: hidden;

    .news-stories {
      position: relative;
      margin: auto;
      width: 395px;
      height: 700px;
      background-color: rgb(var(--color-black));

      .background-noise {
        position: absolute;
        background-size: cover;
        filter: blur(10px);
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        opacity: 0.7;

      }

      .news-content {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        background-clip: padding-box;
        height: 100%;
        background-position: center;
        background-repeat: no-repeat;
        background-size: contain;
        background-origin: content-box;

        .news-head {
          height: 40px;
          padding: 10px;
          display: flex;
          align-items: center;

          &__timeline {
            flex: 1;
            border-radius: 5px;
            height: 5px;
            background-color: rgb(var(--color-gray-50));
            transition: all .3s;

            .timeline-progressbar {
              display: block;
              border-radius: 5px;
              height: 5px;
              background-color: rgb(var(--color-gray-600));
              transition: all .3s;
            }
          }

          &__close {
            border: 0;
            cursor: pointer;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1;
            color: var(--color-black);
            text-shadow: 0 1px 0 #fff;
            margin-left: 15px;
          }
        }

        .news-body {
          position: relative;
          flex: 1 1 auto;
          padding: 1rem;
          overflow-y: auto;
          display: flex;
          justify-content: flex-end;
          flex-direction: column;
          padding-bottom: 20px;

          .news-title {
            font-size: 24px;
            font-weight: 500;
          }

          .news-description {
            font-size: 20px;
            font-weight: 400;
          }
        }
      }

      .news-not-found {
        margin: 20% 10px;
        padding: 20px 10px;
        border-radius: 10px;
        text-align: center;
        background-color: rgb(var(--color-white));
        display: flex;
        flex-direction: column;
      }
    }
  }
}

@media (max-width: 480px) {
  .news-page {
    padding: 0;

    .news-wrapper {
      width: 100%;
      height: 100%;

      .news-stories {
        height: 100%;
        width: 100%;
      }
    }
  }
}

</style>
