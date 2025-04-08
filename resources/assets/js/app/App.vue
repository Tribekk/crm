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
      }).on('connecting', function (ctx) {
        console.log(`connecting: ${ctx.code}, ${ctx.reason}`);
      }).on('connected', function (ctx) {
        console.log(`connected over ${ctx.transport}`);
      }).on('disconnected', function (ctx) {
        console.log(`disconnected: ${ctx.code}, ${ctx.reason}`);
      });
      const privateChannel = centrifuge.newSubscription(`fkc:user-${user.id}`, {
        token: user.broadcastPrivateToken
      })
      privateChannel.subscribe()
      console.log('subscribe: ' + `user-${user.id}`)
      privateChannel.on('publication', ({data}) => {
        console.log('publication')
        console.log(data)
        this.$store.dispatch('broadcastProcess', data);
      })
      centrifuge.connect();
      console.log('connect')
    },
  },
};
</script>
