<template>
  <div>
    <div class="box">
      <div class="flex items-center px-5 py-5 sm:py-3 border-b">
        <h2 class="font-medium text-base mr-auto">
          Уведомления
        </h2>
      </div>
      <div class="flex flex-col">
        <div class="p-5 flex items-center">
          <div class="mr-auto">
            Получать Email уведомления
          </div>
          <input
            v-model="notifications.receive_email"
            @change="update('receive_email',notifications.receive_email)"
            type="checkbox"
            class="switch warning_background"
            checked
          >
        </div>
        <div
          v-if="!$store.getters['user/isAdmin']"
          class="p-5  flex items-center"
        >
          <div class="mr-auto">
            Новые сообщения
          </div>
          <input
            v-model="notifications.new_message"
            @change="update('new_message',notifications.new_message)"
            type="checkbox"
            class="switch warning_background"
            checked>
        </div>
        <div
          v-if="!$store.getters['user/isAdmin']"
          class="p-5  flex items-center"
        >
          <div class="mr-auto">
            Статусы заявок
          </div>
          <a @click="$refs.setStatusNotification.show()" class="color-blue-500">
            Изменить
          </a>
        </div>

        <div class="p-5  flex items-center">
          <div class="mr-auto">
            Получать уведомления о YoCoins
          </div>
          <input
            v-model="notifications.yocoins"
            @change="update('yocoins',notifications.yocoins)"
            type="checkbox"
            class="switch warning_background"
            checked>
        </div>

        <div class="p-5 flex items-center">
          <div class="mr-auto">
            Push-уведомления о смене статуса заявки
          </div>
          <input
              v-model="notifications.push_notifications"
              @change="update('push_notifications',notifications.push_notifications)"
              type="checkbox"
              class="switch warning_background"
              checked
          >
        </div>

        <modal ref="setStatusNotification">
          <template v-slot:title>
            Настройка уведомлений по статусам
          </template>
          <template v-slot:body>
            <div class="row">
              <div v-for="status in statusList" :key="'status'+status.id" class="col-12 col-md-6 mt-2">
                <input
                  v-model="notifications.statuses[status.id]"
                  @change="update('statuses',notifications.statuses)"
                  :id="'status'+status.id"
                  type="checkbox"
                  :value="status.id"
                >
                <label :for="'status'+status.id">{{ status.title }}</label>
              </div>
            </div>
          </template>
        </modal>
      </div>
    </div>
<!--    <template v-if="!$store.getters['user/isAdmin']">
      <h2 class="font-light text-xl mt-6 ml-5 mb-2">
        Telegram бот
      </h2>
      <div class="box p-5">
        <p class="font-light">
          Для оперативной работы с площадкой вы можете воспользоваться нашим Telegram ботом, с его помощью вы можете
          получать всю актуальную информацию по продуктам, банкам, получать уведомления и многое другое. &lt;!&ndash;Подробнее о
        возможностях бота можете
        <router-link
          :to="{name:'articles-show', params:{id:31188892}}"
          class="text-blue-400"
          target="_blank"
        >
          прочитать в нашей статье
        </router-link>&ndash;&gt;
        </p>

        <button
          v-if="!$store.getters['user/botConnect']"
          @click="connectTelegram"
          class="btn btn-primary mt-4"
        >
          Подключить
        </button>
        <div
          v-if="$store.getters['user/botConnect']"
          class="alert alert-success mt-4"
        >
          Telegram бот подключен
        </div>
        <button
          v-if="$store.getters['user/botConnect']"
          @click="disconnectTelegram"
          class="btn btn-danger mt-4"
        >
          Отключить
        </button>
      </div>
    </template>-->
    <modal ref="modalConnectTelegram" :size="'sm'" :title="{align:'_center'}">
      <template v-slot:title>
        Подключение YoFin бота
      </template>
      <template v-slot:body>
        <div class="flex flex-col items-center mb-6 mx-4">
          <a
            @click="$refs.modalConnectTelegram.hide()"
            :href="telegramBotLink"
            target="_blank"
            class="btn btn-primary"
          >
            Перейти в Телеграм
          </a>
        </div>
      </template>
    </modal>
  </div>
</template>

<script>

import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import ApiNotificationService from "@/js/api/NotificationService";
import { BidStatusesForNotificationEnum } from "@/js/api/Enums/BidStatusesEnum";
import SocialService from "@/js/api/Base/SocialService";

export default {
  name: "Notifications",
  components: {Modal},
  data() {
    return {
      telegramBotLink: null,
      notifications: {}
    }
  },
  async created() {
    this.notifications = await ApiNotificationService.getNotificationSettings();
  },
  computed: {
    /** Список статусов */
    statusList() {
      return Object.values(BidStatusesForNotificationEnum)
    },
    selectedAllBank() {
      return this.statuses.length === this.bankList.length
    },
  },
  methods: {
    update(field, value) {
      ApiNotificationService.update(field, value);
    },
    connectTelegram() {
      SocialService.getTelegramLink()
        .then(response => {
          this.telegramBotLink = response.url
          this.$refs.modalConnectTelegram.show()
        });
    },
    disconnectTelegram() {
      SocialService.disconnectTelegram()
        .then(() => {
          this.$toast.success('Учетная запись откреплена!')
        });
    }
  }
}
</script>

<style scoped>

</style>
