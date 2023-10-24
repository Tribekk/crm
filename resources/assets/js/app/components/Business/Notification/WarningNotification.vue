<template>
  <div v-if="hideNotificationWarning() && show" class="warning-notification">
    <div class="">
      Важные изменения о временном изменении в процессе выдачи гарантий <b>ОТП-Банка</b> -
      <b class="cursor-pointer" @click="$refs.modalWarning.show()">Подробнее</b>
    </div>
    <span @click="hideNotification()">
      <svg-x class="cursor-pointer"/>
    </span>

    <modal-warning ref="modalWarning"/>
  </div>
</template>

<script>
import Cookies from 'js-cookie';
import ModalWarning from "@app/components/_ui/Modals/ModalWarning.vue";
import SvgX from "@app/components/svg/SvgX.vue";

export default {
  name: "WarningNotification",
  components: {SvgX, ModalWarning},
  data() {
    return {
      show: true
    }
  },
  methods: {
    hideNotificationWarning() {
      return !Cookies.get('hide-warning-notification') ?? false
    },
    hideNotification() {
      Cookies.set('hide-warning-notification', true)
      this.show = false
    }
  },
  mounted() {
    if (!Cookies.get('hide-warning-modal')) {
      this.$refs.modalWarning.show();
      Cookies.set('hide-warning-modal', true)
    }
  }
};
</script>

<style lang="scss" scoped>
.warning-notification {
  padding: 10px 20px;
  background-color: rgb(var(--color-yellow-600));
  display: flex;
  justify-content: space-between;
}

@media (max-width: 480px) {
  .new-agent {
    padding: 5px 10px;
    font-size: 0.8rem;
  }
}
</style>
