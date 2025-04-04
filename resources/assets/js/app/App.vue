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
      const endpoint = `${import.meta.env.VITE_APP_BROADCAST_HOST || 'wss://localhost:8000'}/connection/websocket`
      const centrifuge = new Centrifuge(endpoint, {
        token: user.broadcastPublicToken
      })
      const privateChannel = centrifuge.newSubscription(`yobox:user-${user.id}`, {
        token: user.broadcastPrivateToken
      })
      privateChannel.subscribe()
      privateChannel.on('publication', ({data}) => {
        debugger
        this.$store.dispatch('broadcastProcess', data);
      });
      centrifuge.connect();
    },
  },
};
</script>
