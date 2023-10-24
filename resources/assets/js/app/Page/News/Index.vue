<template>
  <div class="content">
    <div class="content-wrapper">
      <div class="content-head">
        <h2 class="content-head_title">
          Новости
        </h2>
        <div class="content-head_actions flex">
          <router-link
            v-if=" $store.getters['user/hasPermission'](['users.create'])"
            :to="{name:'news-create'}"
            class="btn  btn-outline-primary _hide_sm_text"
          >
            <svg-plus class="lucide w-4 h-4 mr-2"/>
            Добавить новость
          </router-link>
        </div>
      </div>

      <div
        v-if="lazyLoading || !loading"
        class="grid grid-cols-12 gap-6 mt-5"
      >
        <div
          v-for="news in items"
          :key="news.id"
          :to="{name:'news-show', params:{id:news.id}}"
          class="intro-y col-span-12 md:col-span-6 lg:col-span-6 xl:col-span-4"
        >
          <div class="box">
            <div class="p-5">
              <div
                class=" image-fit rounded-md overflow-hidden before:block before:absolute before:w-full before:h-full before:top-0 before:left-0 before:z-10 before:bg-gradient-to-t before:from-black before:to-black/10"
              >
                <img alt="Logo" class="rounded-md img-cover" :src="news.banners['256x256'].path">
              </div>
              <div class="text-slate-600 dark:text-slate-500 mt-5">
                <div class="flex items-center">
                  <svg-link class="lucide w-4 h-4 mr-2"/>
                  ID: {{ news.id }}
                </div>
                <div class="flex items-center mt-2">
                  <svg-info class="lucide w-4 h-4 mr-2"/>
                  Заголовок: {{ news.title }}
                </div>
                <div class="flex items-center mt-2">
                  <svg-calendar class="lucide w-4 h-4 mr-2"/>
                  Создана: {{ news.createdAt | dateFormat }}
                </div>
              </div>
            </div>
            <div class="p-5 border-t">

              <div
                class="flex justify-center lg:justify-end items-center ">
                <a
                  @click="openNews(news.id)"
                  class="flex items-center text-primary mr-auto"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                       stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                       class="lucide w-4 h-4 mr-1">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                  </svg>
                  Preview
                </a>
                <router-link
                  :to="{name:'news-update', params:{id:news.id}}"
                  class="flex items-center mr-3"
                >
                  <svg-edit class="lucide w-4 h-4 mr-1"/>
                  Редактировать
                </router-link>
              </div>

              <div
                @click="deleteNews(news.id)"
                class="btn btn-danger right-2 top-2 absolute"
              >
                <svg-trash/>
              </div>

            </div>
          </div>
        </div>
      </div>
      <template v-if="loading">
        <line-loader/>
      </template>
      <template v-if="!loading && items.length === 0">
        <yo-table-result-not-found/>
      </template>

    </div>

    <show-news-modal
      :news="items"
      ref="showNewsModal"
    />

  </div>
</template>

<script>
import { parseISO, format } from 'date-fns'
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import tableFilterMixin from "@app/mixins/table-filter";
import ApiNewsService from "@/js/api/NewsService";
import SvgPlus from "@app/components/svg/SvgPlus.vue";
import SvgEdit from "@app/components/svg/SvgEdit.vue";
import SvgLink from "@app/components/svg/SvgLink.vue";
import SvgCalendar from "@app/components/svg/SvgCalendar.vue";
import SvgInfo from "@app/components/svg/SvgInfo.vue";
import ShowNewsModal from "@app/modules/Base/News/Show/Modal.vue";
import SvgTrash from "@app/components/svg/SvgTrash.vue";

export default {
  name: 'NewsList',
  mixins: [tableFilterMixin],
  components: {
    SvgTrash,
    SvgInfo, SvgCalendar, SvgLink, SvgEdit, SvgPlus, YoTableResultNotFound, LineLoader, ShowNewsModal},
  filters: {
    dateFormat(v) {
      if (!v) return ''
      return format(parseISO(v), 'dd.MM.yyyy HH:mm');
    },
  },
  created() {
    this.loadItems()
  },
  methods: {
    async loadItems() {
      this.loading = true;
      await ApiNewsService.get({
        page: this.page,
        itemsPerPage: this.itemsPerPage,
        filter: this.filter,
        sort: this.sort,
      }).then(result => {

        if (!this.lazyLoading) {
          this.items = result.items
        } else {
          this.items.push(...result.items)
        }
        this.pagination = {
          total: result.total,
          lastPage: result.lastPage,
        };

      }).finally(() => {
        this.loading = false;
        this.lazyLoading = false;
      });
    },

    getRoleTitle(role) {
      return Object.values(this.roles).find(item => item.id === role).title || 'Не определена';
    },

    openNews(id) {
      this.$refs.showNewsModal.show(id);
    },
    deleteNews(id) {
      ApiNewsService.delete(id)
        .then(()=>{
          this.$toast.success('Новость удалена!')
          this.loadItems()
        })
    },
  },

  watch: {}
};
</script>

<style lang="scss" scoped>
.table-news {
  tbody {
    tr {

      td[data-col-name="id"]:before {
        content: 'ID';
      }

      td[data-col-name="title"]:before {
        content: 'Наименование';
      }

      td[data-col-name="count-user"]:before {
        content: 'Пользователей';
      }
    }
  }
}

@media (max-width: 480px) {
  .table-roles {
    tbody {
      tr {
        td[data-col-name="id"] {
          flex-basis: 50%;
          order: 1;
        }

        td[data-col-name="count-user"] {
          flex-basis: 50%;
          order: 2;
        }

        td[data-col-name="title"] {
          flex-basis: 100%;
          order: 3;
        }
      }
    }
  }
}
</style>
