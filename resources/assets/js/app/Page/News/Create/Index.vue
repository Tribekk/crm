<template>
  <div class="content">

    <div class="content-wrapper">
      <div class="content-head">
        <h2 class="content-head_title">
          Создание новости
        </h2>
        <div class="content-head_actions flex">
          <button @click="createNews" class="btn  btn-primary">
            Создать
          </button>
        </div>
      </div>

      <div class="form-group">
        <label for="newsType">Тип новости</label>
        <select
          v-model="newsType"
          @change="changeNewsType"
          class="form-select"
          id="newsType"
        >
          <option :value="newsTypesEnum.HEAD_NOTIFICATION.id">Уведомление в шапке сайта</option>
          <option :value="newsTypesEnum.STORIES.id">Сторис для главной</option>
        </select>
      </div>
      <create-stories
        v-if="newsType == newsTypesEnum.STORIES.id"
        :news="news"
      />
      <create-head-notification
        v-if="newsType == newsTypesEnum.HEAD_NOTIFICATION.id"
        :news="news"
      />
    </div>
  </div>
</template>

<script>
import ApiNewsService from "@/js/api/NewsService";
import { NewsTypesEnum } from "@/js/api/Enums/NewsTypesEnum";
import CreateStories from "./_component/CreateStories.vue";
import CreateHeadNotification from "./_component/CreateHeadNotification.vue";

export default {
  name: "CreateNews",
  components: {CreateHeadNotification, CreateStories},
  data() {
    return {
      news: {
        type: NewsTypesEnum.STORIES,
        title: null,
        startAt: null,
        endAt: null,
        delay: 10,
        background: '#ffcf11',
        banners: {
          size_256x256: {
            blob: null
          },
          background: {
            blob: null
          },
        }
      },
      newsType: null,
      newsTypesEnum: NewsTypesEnum
    }
  },
  created() {
    this.newsType = this.newsTypesEnum.STORIES.id
    this.changeNewsType();
  },
  methods: {
    changeNewsType() {
      if (this.newsType === NewsTypesEnum.HEAD_NOTIFICATION.id) {
        this.news = {
          type: NewsTypesEnum.HEAD_NOTIFICATION.id,
          title: null,
          description: null,
          startAt: null,
          endAt: null,
          closed: 10,
        };
      }
      if (this.newsType === NewsTypesEnum.STORIES.id) {
        this.news = {
          type: NewsTypesEnum.STORIES.id,
          title: null,
          startAt: null,
          endAt: null,
          delay: 10,
          banners: {
            size_256x256: {
              blob: null,
              file: null,
            },
            background: {
              blob: null,
              file: null,
            },
          }
        };
      }
    },
    createNews() {

      let form = new FormData();
      form.set('type', this.news.type);
      if (this.newsType == this.newsTypesEnum.STORIES.id) {
        form.set('title', this.news.title);
        form.set('startAt', this.news.startAt);
        form.set('endAt', this.news.endAt);
        form.set('delay', this.news.delay);
        form.append('image256', this.news.banners.size_256x256.file);
        form.append('image256Filename', this.news.banners.size_256x256.filename);
        form.append('imageBackground', this.news.banners.background.file);
        form.append('imageBackgroundFilename', this.news.banners.background.filename);
      }

      ApiNewsService.store(form)
        .then(result => {
          console.log(result);
          this.$toast.success('Новость добавлена');
          this.$router.push({'name': 'news-index'})
        })
        .catch(error => {
          console.warn(error);
          this.$toast.warning('Ошибка создания');
        })
    },
  }
}
</script>

<style lang="scss" scoped>
</style>
