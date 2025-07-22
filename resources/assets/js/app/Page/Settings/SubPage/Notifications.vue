<template>
  <div id="agentProfileSetting" class="box mt-4">
    <div class="p-5">
      <div class="row">
        <div v-for="notification in notifications" :key="notification.value" class="col-12 col-md-6 mt-2">
          <input
            :id="`notification-${notification.value}`"
            v-model="selectedNotifications"
            :value="notification.value"
            class="switch"
            type="checkbox"
            @change="onChange"
          >
          <label :for="`notification-${notification.value}`">{{ notification.title }}</label>
        </div>
      </div>
      <div class="grid grid-cols-12 mt-4">
        <div class="col-span-12 text-right">
          <button class="btn btn-secondary mr-2" @click="notificationTest">
            Проверить работу push-уведомлений
          </button>
        </div>
      </div>
    </div>

  </div>
</template>

<script>

import {extend, localize, ValidationObserver, ValidationProvider} from "vee-validate";
import AuthUserService from "@/js/api/Base/AuthUserService";
import {required} from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import ApiListService from "@/js/api/List/ListService";

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: "Notifications",
  data() {
    return {
      notifications: [],
      selectedNotifications: [],
    }
  },
  async created() {
    this.selectedNotifications = this.$store.getters["user/notificationsSettingList"];
    this.notifications = await ApiListService.notification();
  },
  methods: {
    async onChange() {
      await AuthUserService.updateNotifications({
        'notifications': this.selectedNotifications
      })
    },
    notificationTest() {
      console.log('Notification Test')
      navigator.serviceWorker.getRegistration().then((registration) => {
        registration.showNotification('Проверка уведомлений', {
          icon: '/images/logo/logo.png',
          body: `Всё работает, ${this.$store.getters["user/firstName"]} ${this.$store.getters["user/middleName"]} 🤗`,
          tag: 'notification-test',
        }).then(() => {
          console.log('Проверка уведомлений: открыли уведомление')
        });
      });
    },
  },
}
</script>

<style scoped>

</style>
