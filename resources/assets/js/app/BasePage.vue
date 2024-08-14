<template>
  <div class="page">
    <!--    <warning-notification/>-->
    <birthday-notification v-if="$store.getters['user/todayBirthday']"/>
    <!--    <notification v-if="$store.getters['user/isAgent'] && $store.getters['user/agent/isNew']"/>-->
    <!--    <stock-notification v-if="$store.getters['user/isAgent'] && !$store.getters['user/agreeStock']"/>-->


    <app-header/>
    <main class="page-body">
      <app-menu/>
      <div
        class="page-content"
        :class="classes"
      >
        <transition name="fade">
          <router-view></router-view>
        </transition>
      </div>
    </main>

    <bitrix-widget/>

  </div>
</template>

<script>
import AppHeader from "@app/components/Page/AppHeader.vue";
import AppMenu from "@app/components/Page/AppMenu";
import BirthdayNotification from "@app/components/Business/Notification/BirthdayNotification.vue";
import BitrixWidget from "@app/components/BitrixWidget.vue";
import {register as registerCrmStore} from "./store/crm";

export default {
  name: 'BasePage',
  components: {
    BitrixWidget,
    BirthdayNotification,
    AppMenu,
    AppHeader,
  },
  computed: {
    classes() {
      return {
        'overflow-x-auto': this.$route.name === 'board'
      }
    }
  },
  created() {
    document.documentElement.classList.add('design-v2');
    document.body.classList.add('bg_gray');
    //document.documentElement.classList.add('bg_gray');

    registerCrmStore(this.$store);
    this.$store.dispatch('crm/loadBoards');
  }
};
</script>

<style lang="scss" scoped>

@media (max-width: 480px) {
  .fade-leave-active {
    transition: all .3s;
  }
  .fade-leave-to {
    position: absolute;
    transform: translateX(-100%);
  }

  .fade-enter-active {
    transition: all .3s;
  }
  .fade-enter {
    position: absolute;
    transform: translateX(100%);
  }
}


@keyframes trambling-animation {
  0%, 50%, 100% {
    transform: rotate(0deg);
  }
  10%, 30% {
    transform: rotate(-10deg);
  }
  20%, 40% {
    transform: rotate(10deg);
  }
}


</style>
