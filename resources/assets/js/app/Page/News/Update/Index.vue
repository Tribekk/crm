<template>
  <div class="content">

    <div class="content-wrapper">
      <div class="content-head">
        <h2 class="content-head_title">
          Редактирование новости
        </h2>
        <div class="content-head_actions flex">
          <button @click="updateNews" class="btn  btn-primary">
            Сохранить
          </button>
        </div>
      </div>

      <div class="form-group">
        <label for="newsType">Тип новости</label>
        <select
          :value="news.type"
          class="form-select"
          id="newsType"
          disabled
        >
          <option :value="newsTypesEnum.HEAD_NOTIFICATION.id">Уведомление в шапке сайта</option>
          <option :value="newsTypesEnum.STORIES.id">Сторис для главной</option>
        </select>
      </div>
      <template v-if="news">
        <update-stories
          v-if="news.type == newsTypesEnum.STORIES.id"
          :propNews="news"
        />
        <update-head-notification
          v-if="news.type == newsTypesEnum.HEAD_NOTIFICATION.id"
          :news="news"
        />
      </template>
    </div>
  </div>
</template>

<script>
import ApiNewsService from "@/js/api/NewsService";
import { NewsTypesEnum } from "@/js/api/Enums/NewsTypesEnum";
import UpdateStories from "./_component/UpdateStories.vue";
import UpdateHeadNotification from "./_component/UpdateHeadNotification.vue";

export default {
  name: "CreateNews",
  components: {UpdateHeadNotification, UpdateStories},
  data() {
    return {
      news: null,
      newsTypesEnum: NewsTypesEnum
    }
  },
  created() {
    ApiNewsService.show(this.$route.params.id)
      .then(news => {
        this.news = news;
      })
  },
  methods: {
    updateNews() {
      ApiNewsService.update(this.news.id, this.news)
        .then(() => {
          this.$toast.success('Новость сохранена');
          this.$router.push({'name': 'news-index'})
        })
        .catch(error => {
          console.error(error);
          this.$toast.warning('Ошибка создания');
        })
    },
  }
}
</script>

<style lang="scss" scoped>
</style>
