<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'agent-acts-index'}">Уведомления</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>

    <div class="content-wrapper">
      <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="col-span-12 lg:col-span-4 2xl:col-span-3 flex lg:block flex-col-reverse">
          <div class="intro-y box bg-primary-2 p-5">
            <div>
              <div
                @click="filter.tag='TagAll'"
                :class="{'active': filter.tag==='TagAll'}"
                class="flex items-center px-3 py-2 mt-2 rounded-md cursor-pointer"
              >
                <svg-check-circle class="lucide w-4 h-4 mr-2"/>
                Все
              </div>
              <div
                @click="filter.tag='TagNewMessage'"
                :class="{'active': filter.tag==='TagNewMessage'}"
                class="flex items-center px-3 py-2 mt-2 rounded-md cursor-pointer"
              >
                <yo-svg-message class="lucide w-4 h-4 mr-2"/>
                Сообщения
              </div>
              <div
                @click="filter.tag='TagBidReleased'"
                :class="{'_active': filter.tag==='TagBidReleased'}"
                class="flex items-center px-3 py-2 mt-2 rounded-md cursor-pointer"
              >
                <yo-svg-verify class="lucide w-4 h-4 mr-2"/>
                Выдачи
              </div>
              <div
                @click="filter.tag='TagBidStatus'"
                :class="{'_active': filter.tag==='TagBidStatus'}"
                class="flex items-center px-3 py-2 mt-2 rounded-md cursor-pointer"
              >
                <yo-svg-change class="lucide w-4 h-4 mr-2"/>
                Смена статуса
              </div>
              <div
                @click="filter.tag='TagActGenerate'"
                :class="{'_active': filter.tag==='TagActGenerate'}"
                class="flex items-center px-3 py-2 mt-2 rounded-md cursor-pointer"
              >
                <yo-svg-receipt class="lucide w-4 h-4 mr-2"/>
                Акт
              </div>
              <div
                @click="filter.tag='TagMain'"
                :class="{'_active': filter.tag==='TagMain'}"
                class="flex items-center px-3 py-2 mt-2 rounded-md cursor-pointer"
              >
                <svg-info class="lucide w-4 h-4 mr-2"/>
                Системные
              </div>
              <div
                @click="filter.tag='TagYoCoin'"
                :class="{'_active': filter.tag==='TagYoCoin'}"
                class="flex items-center px-3 py-2 mt-2 rounded-md cursor-pointer"
              >
                <svg-info class="lucide w-4 h-4 mr-2"/>
                Yo Coin
              </div>
            </div>
          </div>
        </div>

        <div class="col-span-12 lg:col-span-8 2xl:col-span-9">
          <div class="intro-y flex flex-col-reverse sm:flex-row items-center">
            <div class="w-full sm:w-auto relative mr-auto mt-3 sm:mt-0">
              <input v-model="filter.search" type="text" class="form-control w-full sm:w-64 box px-10"
                     placeholder="Найти...">
            </div>
          </div>


          <div v-if="notifications.length > 0" class="notification-list">
            <div v-for="(notification, key) in notifications" :key="'notification-'+key">
              <div class="notification-day">
                <!--              Сегодня-->
              </div>
              <div class="notification-item">
                <div class="notification-wrapper">
                  <div class="notification-logo">

                    <yo-svg-change v-if="notification.type === 'status'"/>
                    <svg-share v-else-if="notification.type === 'shared-agent'"/>
                    <yo-svg-verify v-else-if="notification.type === 'change-curator'"/>
                    <yo-svg-receipt v-else-if="notification.type === 'act-available'"/>
                    <yo-svg-verify v-else-if="notification.type === 'released'"/>
                    <yo-svg-message v-else-if="notification.type === 'message'"/>
                    <svg-info v-else/>

                  </div>
                  <div class="notification-content">
                    <div class="notification-title">
                      {{ notification.title }}
                    </div>
                    <div class="notification-description">
                      {{ notification.message }}
                    </div>
                  </div>
                  <div class="notification-date">
                    {{ notification.createdAt | dateFormat }}
                  </div>
                </div>
              </div>

            </div>
          </div>
          <div v-else class="result-not-found intro-y box bg-primary-2 p-5 mt-6 h-full">
            <img class="result-not-found__image" src="@/images/icons/empty-box.png">
            <h3 class="result-not-found__title">Список уведомлений пуст</h3>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script>

import ApiNotificationService from "@/js/api/NotificationService";
import { format, parseISO } from "date-fns";
import SvgInfo from "@app/components/svg/SvgInfo.vue";
import SvgShare from "@app/components/svg/SvgShare.vue";
import YoSvgVerify from "@app/components/svg/yo/SvgVerify.vue";
import YoSvgMessage from "@app/components/svg/yo/SvgMessage.vue";
import YoSvgReceipt from "@app/components/svg/yo/SvgReceipt.vue";
import YoSvgChange from "@app/components/svg/yo/SvgChange.vue";
import SvgCheckCircle from "@app/components/svg/SvgCheckCircle.vue";

export default {
  name: 'Index',
  components: {
    SvgCheckCircle,
    YoSvgChange, YoSvgReceipt, YoSvgMessage, YoSvgVerify, SvgShare, SvgInfo
  },
  filters: {
    dateFormat(v) {
      return format(parseISO(v), 'HH:mm');
    },
  },
  data() {
    return {
      notifications: [],
      /** Параметры GET-запроса */
      urlQuery: {
        page: 1
      },
      filter: {
        tag: 'TagAll',
        search: null,
      },
      filter_delay: 500,
      /** Таймер для отложенного поиска */
      searchTimer: null,
      /** Флаг блокировки отслеживания изменений */
      blockWatcher: false,
    }
  },
  created() {
    this.loadNotifications()
  },
  methods: {
    loadNotifications() {
      ApiNotificationService.all(this.filter)
        .then(result => {
          this.notifications = result.list
        })
    },
    async delayedSearchResult() {
      if (!this.blockWatcher) {
        clearTimeout(this.searchTimer);
        this.searchTimer = setTimeout(
          () => {
            this.blockWatcher = false;
            this.loadNotifications();
          },
          this.filter_delay
        );
      }
    },
  },
  watch: {
    itemsPerPage() {
      this.loadNotifications();
    },
    page() {
      if (!this.blockWatcher) {
        this.urlQuery.page = this.page;
        this.$router.push({name: 'notification-index', query: this.urlQuery});
      }
    },
    'filter.tag'() {
      this.loadNotifications()
    },
    'filter.search'() {
      this.delayedSearchResult()
    },
  }
};
</script>

<style lang="scss" scoped>

.notification-list {
  display: flex;
  margin-top: 40px;
  flex-direction: column;

  .notification-day {
    text-align: center;
    color: rgb(var(--color-gray-300));
    font-weight: 500;
    margin-top: 15px;
  }

  .notification-item {
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    padding: 12px;
    margin-top: 10px;
    border: 1px solid rgb(var(--color-gray-100));

    &:hover {
      box-shadow: 0 12px 14px 0 rgb(0 0 0 / 20%);
      transform: translateY(-2px);
    }

    .notification-wrapper {
      display: flex;
      flex-direction: row;
      position: relative;

      .notification-logo {
        padding: 15px;
        min-width: 60px;
        width: 60px;
        height: 60px;
        color: rgb(var(--color-gray-600));
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .notification-date {
        position: absolute;
        color: rgb(var(--color-gray-400));
        right: 10px;
        top: 5px;
      }

      .notification-content {
        display: flex;
        flex-direction: column;
        margin-left: 20px;

        .notification-title {
          font-size: 20px;
          font-weight: 600;
          color: rgb(var(--color-gray-800));
          text-align: left;
        }

        .notification-description {
          text-align: left;
          font-size: 14px;
          margin-top: 7px;
        }
      }
    }
  }
}

@media (max-width: 480px) {

  .notification-list {
    margin-top: 10px;

    .notification-item {

      .notification-wrapper {

        .notification-logo {
          min-width: 40px;
          width: 40px;
          height: 40px;
          padding: 7px;
        }

        .notification-date {
          right: 0;
          top: 0;
          font-size: 12px;
        }

        .notification-content {

          .notification-title {
            font-size: 16px;
          }

          .notification-description {
            text-align: left;
            font-size: 14px;
            margin-top: 7px;
          }
        }
      }
    }
  }
}

.dark .notification-list {
  .notification-item {
    background-color: rgb(var(--color-darkmode-600));
    border-color: rgb(var(--color-darkmode-500));
    color: rgb(var(--color-gray-200));

    .notification-wrapper {
      .notification-logo {
        color: rgb(var(--color-gray-200));
      }
      .notification-content .notification-title{
        color: rgb(var(--color-gray-200));
      }
      .notification-content .notification-description{
        color: rgb(var(--color-gray-400));
      }
    }
  }
}

.page-toolbar {
  background-color: rgb(var(--color-gray-200));
  padding: 10px 10px 10px 20px;
  margin-bottom: 20px;
}
</style>
