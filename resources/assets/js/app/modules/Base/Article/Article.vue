<template>
  <div class="content content_no-bottom-padding h-full">
    <top-bar :marginBottom="false">
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'articles-yo-coin'}">YoFin Coin</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>

    <div class="content-wrapper article-page">

      <iframe id="tildaFrame" class="tilda-frame" height="100%" width="100%" frameborder="0" seamless="seamless">

      </iframe>
    </div>
  </div>
</template>

<script>
import ApiArticleService from "@/js/api/ArticleService";
import AuthUserService from "@/js/api/Base/AuthUserService";

export default {
  name: "Article",
  data() {
    return {
      article: {
        status: null,
        result: null
      },
    };
  },
  mounted() {
    this.loadArticle();
    AuthUserService.sendClick('visit-articles');
  },
  methods: {
    async loadArticle() {
      const data = await ApiArticleService.show(this.$route.params.id)
      if (data) {
        this.article = data.page;
      }
      if (this.article.status === 'FOUND') {
        let iframe = document.getElementById('tildaFrame');
        //iframe.srcdoc = this.article.result.html.replace('/<div class=".*?" id="tildacopy" data-tilda-sign=".*?">/gm', '<div style="display:none">');
        iframe.srcdoc = this.article.result.html;
      }
    },
  }
}
</script>

<style scoped>
.tilda-frame {
  position: absolute;
  top: 0;
  left: 0;
  bottom: 0;
  right: 0;
  /*min-height: 80vh;*/
}

.article-page {
  position: relative;
  height: calc(100% - 68px);
}
</style>
