<template>
  <v-dropdown :placement="'bottom-end'" ref="notificationPopup">
    <div @click="markRead" class="notification cursor-pointer">
      <svg-notification class="lucide notification__icon"/>
      <div v-if="$store.getters['user/notifications'].unreadCount > 0" class="notification-amount">
        <div v-if="$store.getters['user/notifications'].unreadCount < 100">
          {{ $store.getters["user/notifications"].unreadCount }}
        </div>
        <div v-else>
          99
        </div>
      </div>
    </div>

    <template #popper>
      <div class="notification-block">
        <div class="notification-title">
          Уведомления
        </div>
        <div class="notifications-list-wrapper">
          <div v-if="$store.getters['user/notifications'].list.length > 0" class="notification-list">
            <button
              v-for="notification in $store.getters['user/notifications'].list"
              @click="notificationCheck(notification)"
              :key="notification.id"
              :class="{ '__no-read': !notification.readAt }"
              class="notification-item text-left"
            >
              <div class="notify_icon">
                <svg-info :height="20" :weight="20"/>
              </div>
              <div class="notify_content">
                <div class="notify_title">
                  {{ notification.title }}
                  <div class="notify_date">
                    {{ notification.createdAt | dateFormat }}
                  </div>
                </div>
                <div class="notify_message">
                  {{ notification.message }}
                </div>
              </div>
            </button>
          </div>
          <div v-else class="notification-empty">
            Вы всё прочитали
          </div>

        </div>
        <div class="text-center p-2">
          <router-link
            tag="button"
            class="btn   btn-outline-secondary btn-sm"
            :to="{name:'notification-index'}"
          >
            Открыть все
          </router-link>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>
import SvgNotification from "@app/components/svg/SvgNotification.vue";
import SvgInfo from "@app/components/svg/SvgInfo.vue";
import ApiNotificationService from "@/js/api/NotificationService";
import { format, parseISO } from "date-fns";

export default {
  name: "UserNotification",
  components: {SvgInfo, SvgNotification},
  filters: {
    dateFormat(v) {
      return format(parseISO(v), 'HH:mm');
    },
  },
  methods: {
    markRead() {
      ApiNotificationService.markRead()
    },
    notificationCheck(notification) {
      this.$refs.notificationPopup.hide();
      if (!!notification.action && this.$route.path !== notification.action) {
        this.$router.push({ path: notification.action });
      }
      this.$store.dispatch('user/loadNotifications');
    },
  }
};
</script>

<style lang="scss" scoped>

.notification {
  position: relative;

  .notification__icon {
    height: 1.25rem;
    width: 1.25rem;
  }

  .notification-amount {
    position: absolute;
    background: rgb(var(--color-primary));
    top: -8px;
    right: -8px;
    width: 18px;
    height: 18px;
    color: rgb(var(--text-primary));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
  }
}

.dark .notification-block {
  background-color: rgb(var(--color-darkmode-700));
  color: rgb(var(--color-gray-200));

  .notifications-list-wrapper .notification-list .notification-item {
    background-color: rgb(var(--color-darkmode-600));
    color: rgb(var(--color-gray-200));

    &.__no-read {
      background: rgb(var(--color-primary));
      color: rgb(var(--text-primary));
      .notify_content .notify_message {
        color: rgb(var(--color-gray-200));
      }
    }

    &:hover {
      background: rgb(var(--color-primary));
      color: rgb(var(--text-primary));
    }

    .notify_content .notify_title .notify_date {
      color: rgb(var(--color-gray-200));
    }
    .notify_content .notify_message {
      color: rgb(var(--color-gray-400));
    }
  }
}

.notification-block {
  padding: 10px;
  width: 350px;
  height: 400px;
  color: rgb(var(--color-gray-800));
  overflow: hidden;
  display: flex;
  flex-direction: column;

  .notification-title {
    margin-bottom: 1.25rem;
    font-weight: 500;
  }

  .notification-empty {
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 18px;
    color: rgb(var(--color-gray-500));
    user-select: none;
  }

  .notifications-list-wrapper {
    overflow-y: auto;
    height: 100%;
    padding-bottom: 20px;
    padding-right: 5px;

    .notification-list {
      overflow-y: auto;

      .notification-item {
        display: flex;
        flex-direction: row;
        background-color: rgb(var(--color-gray-50));
        color: rgb(var(--color-gray-800));
        padding: 10px;
        border-radius: 10px;
        margin-bottom: 10px;
        cursor: pointer;
        position: relative;
        width: 100%;

        .notify_icon {
          padding: 5px;
          border-radius: 50%;
          height: max-content;
          display: flex;
          align-items: center;
          justify-content: center;
          width: 30px;
        }

        .notify_content {
          display: flex;
          flex-direction: column;
          margin-left: 5px;

          .notify_title {
            font-size: 14px;
            font-weight: 600;
            line-height: 14px;


            .notify_date {
              position: absolute;
              right: 8px;
              top: 8px;
              font-size: 10px;
              font-weight: 500;
              color: rgb(var(--color-gray-500));
            }
          }

          .notify_message {
            color: rgb(var(--color-gray-600));
            line-height: 16px;
            font-size: 13px;
            margin-top: 5px;
          }
        }

        &.__no-read, &:hover {
          background: rgb(var(--color-primary));
          color: rgb(var(--text-primary));
          .notify_message {
            color: rgb(var(--text-primary));
          }
        }
      }
    }
  }

}

@media (max-width: 480px) {
  .notification-block {
    margin-right: 0;
    width: 100%;
  }
}

</style>
