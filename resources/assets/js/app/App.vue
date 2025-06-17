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
        // const notification = (new Notification("Привет от Vue.js!", {
        //   icon: "/images/logo/logo.png",
        //   body: "Это тестовое уведомление без сервера",
        //   requireInteraction: true
        // }));
      } catch (error) {
        console.error('[Notifications] error:', error);
      }
    },
  },
};
</script>
