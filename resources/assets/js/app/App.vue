<template>
  <div class="app">
    <base-page/>
  </div>
</template>

<script>
import BasePage from "@app/BasePage.vue";
import {Centrifuge} from "centrifuge";

export default {
  name: 'App',

  components: {
    BasePage,
  },

  created() {
    this.broadcast();
    this.notification();
  },

  methods: {
    broadcast() {
      const user = window.user;
      if (!user || !user.id) {
        return;
      }
      const endpoint = `${import.meta.env.VITE_APP_BROADCAST_HOST || 'ws://localhost:8000'}/connection/websocket`
      const centrifuge = new Centrifuge(endpoint, {
        token: user.broadcastPublicToken
      })
      const privateChannel = centrifuge.newSubscription(`fkc:user-${user.id}`, {
        token: user.broadcastPrivateToken
      })
      privateChannel.subscribe()
      privateChannel.on('publication', ({data}) => {
        this.$store.dispatch('broadcastProcess', data);
      })
      centrifuge.connect();
    },
    async notification() {
      try {
        // Проверяем поддержку Service Worker и Notifications API
        if ('serviceWorker' in navigator && 'Notification' in window) {
          navigator.serviceWorker.register('/sw.js?v=2.0').then(function(registration) {
            console.log('ServiceWorker зарегистрирован');
          }).catch(function(err) {
            console.log('Ошибка регистрации ServiceWorker: ', err);
          });
        }
        if (!("Notification" in window)) {
          console.error('[Notifications] Браузер не поддерживает Notifications API');
          return;
        }
        if (Notification.permission !== "granted") {
          const permission = await Notification.requestPermission();
          if (permission !== "granted") {
            console.error('[Notifications] Разрешение не получено');
          }
        }
        console.info('[Notifications] Включено');
        this.$store.dispatch('notificationSipuniCall', {
          callId: '1750167813.726528',
          dealIds: ['9f2d454f-d804-4aa1-a2f9-da007b3042f9'],
          number: '79991524512',
        });
      } catch (error) {
        console.error('[Notifications] error:', error);
      }
    },
  },
};
</script>
