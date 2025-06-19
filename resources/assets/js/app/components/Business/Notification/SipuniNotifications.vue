<template>
  <div class="sipuni-notifications p-4">
    <div v-for="(call, i) in sipuni.calls" :key="i" class="sipuni-notification-item mb-2 p-4">
      <div class="text-white font-bold">Входящий звонок</div>
      <div class="text-white mt-2">Номер: {{ call.number }}</div>
      <div class="text-right mt-4">
        <button class="btn btn-light mr-2" @click="show(call)">
          Перейти в сделку
        </button>
        <button class="btn btn-light" @click="hide(call)">
          Закрыть
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import {mapGetters} from "vuex";

export default {
  name: "SipuniNotifications",
  computed: {
    ...mapGetters({
      sipuni: 'sipuni',
    }),
  },
  filters: {},
  methods: {
    show(call) {
      this.hide(call)
      this.$router.push({name: 'crm-deal', params: {id: call.dealId}})
    },
    hide(call) {
      this.$store.commit('deleteSipuniCall', call)
    },
  }
};
</script>

<style lang="scss" scoped>
.sipuni-notifications {
  position: fixed;
  bottom: 0;
  right: 0;
  z-index: 9999;

  .sipuni-notification-item {
    width: 400px;
    background: rgb(var(--color-primary));
    box-shadow: rgba(38, 38, 38, 0.04) 0 1px 2px, rgba(38, 38, 38, 0.16) 0 8px 16px;
    border-radius: 8px;
  }
}
</style>
