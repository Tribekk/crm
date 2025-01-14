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
            <b>Email уведомления</b>
          </div>
          <input
              v-model="notifications.receive_email"
              @change="update('receive_email',notifications.receive_email)"
              type="checkbox"
              class="switch warning_background"
              checked
          >
        </div>
        <template v-if="notifications.receive_email">
          <div class="p-5  flex items-center">
            <div class="mr-auto">
              Новые сообщения
            </div>
            <input
                v-model="notifications.new_message"
                @change="update('new_message',notifications.new_message)"
                type="checkbox"
                class="switch warning_background"
            >
          </div>
          <div class="p-5  flex items-center">
            <div class="mr-auto">
              Статусы заявок
            </div>
            <a @click="$refs.setStatusNotification.show()" class="color-blue-500">
              Изменить
            </a>
          </div>
          <div v-if="!$store.getters['user/isEmployee']" class="p-5  flex items-center">
            <div class="mr-auto">
              Запрос дополнительных документов
            </div>
            <input
                v-model="notifications.document_request"
                @change="update('document_request', notifications.document_request)"
                type="checkbox"
                class="switch warning_background"
            >
          </div>
          <div v-if="isAdmin" class="p-5  flex items-center">
            <div class="mr-auto">
              Регистрация нового агента
            </div>
            <input
                v-model="notifications.agent_registered"
                @change="update('agent_registered', notifications.agent_registered)"
                type="checkbox"
                class="switch warning_background"
            >
          </div>
        </template>

        <modal ref="setStatusNotification">
          <template v-slot:title>
            Настройка уведомлений по статусам
          </template>
          <template v-slot:body>
            <div class="row">
              <div v-for="status in statusList" :key="'status' + status.id" class="col-12 col-md-6 mt-2">
                <input
                    v-model="notifications.statuses"
                    @change="update('statuses', notifications.statuses)"
                    :id="'status' + status.id"
                    type="checkbox"
                    :value="status.id"
                >
                <label :for="'status' + status.id">{{ status.title }}</label>
              </div>
            </div>
          </template>
        </modal>
      </div>
    </div>
  </div>
</template>

<script>

import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import ApiNotificationService from "@/js/api/NotificationService";
import {BidStatusesForNotificationEnum} from "@/js/api/Enums/BidStatusesEnum";
import SocialService from "@/js/api/Base/SocialService";

export default {
  name: "Notifications",
  components: {Modal},
  data() {
    return {
      telegramBotLink: null,
      notifications: {},
    }
  },
  async created() {
    this.notifications = await ApiNotificationService.getNotificationSettings();
  },
  computed: {
    statusList() {
      return Object.values(BidStatusesForNotificationEnum);
    },
    isAdmin() {
      return this.$store.getters['user/hasRole']('Администратор +')
        || this.$store.getters['user/hasRole']('Администратор');
    },
  },
  methods: {
    update(field, value) {
      ApiNotificationService.update(field, value);
    },
  }
}
</script>

<style scoped>

</style>
