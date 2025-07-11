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

      const endpoint = `${import.meta.env.VITE_APP_BROADCAST_HOST || 'ws://localhost:8000'}/connection/websocket`;

      // Счетчик неудачных попыток
      let failedAttempts = 0;
      const MAX_RECONNECT_ATTEMPTS = 3; // Максимальное количество попыток

      // Конфигурация Centrifuge с обработкой ошибок
      const centrifuge = new Centrifuge(endpoint, {
        token: user.broadcastPublicToken,
        maxReconnectDelay: 10000, // максимальная задержка переподключения (10 сек)
        minReconnectDelay: 1000,  // минимальная задержка переподключения (1 сек)
        reconnectAttempts: MAX_RECONNECT_ATTEMPTS,
      });

      const privateChannel = centrifuge.newSubscription(`fkc:user-${user.id}`, {
        token: user.broadcastPrivateToken
      });

      privateChannel.subscribe();
      privateChannel.on('publication', ({data}) => {
        this.$store.dispatch('broadcastProcess', data);
      });

      centrifuge.on('connecting', (ctx) => {
        console.log(`[centrifugo by user] попытка подключения (${failedAttempts + 1}/${MAX_RECONNECT_ATTEMPTS})`);
      });

      centrifuge.on('connected', (ctx) => {
        console.log('[centrifugo by user] успешное подключение');
        failedAttempts = 0;
      });

      centrifuge.on('disconnected', (ctx) => {
        console.log(`[centrifugo by user] отключено (${ctx.code}, ${ctx.reason})`);
      });

      centrifuge.on('error', (err) => {
        console.error('[centrifugo by user] ошибка:', err);
        failedAttempts++;

        // Если превышен лимит попыток - отключаемся
        if (failedAttempts >= MAX_RECONNECT_ATTEMPTS) {
          console.error(`[centrifugo by user] достигнут лимит попыток (${MAX_RECONNECT_ATTEMPTS}). Отключаемся.`);
          centrifuge.disconnect();
        }
      });

      // Обработчик ошибок подписки
      privateChannel.on('error', (err) => {
        console.error('[centrifugo by user] ошибка канала:', err);
      });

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
      } catch (error) {
        console.error('[Notifications] error:', error);
      }
    },
  },
};
</script>
