<template>
  <header class="app-header no-print">
    <div class="app-header-wrapper">
      <div class="app-header-block">
        <div class="app-header-content">
          <div class="top-navbar-burger p-5 mr-4">
            <div id="burger-menu" @click="toggleMenu" v-tooltip="'Открыть меню'">
              <i class="pi pi-ellipsis-v" />
            </div>
          </div>
          <a id="link-main" class="app-header__logo" href="/app" title="Главная страница">
            <img alt="" src="@/images/logo/logo.png"/>
          </a>
          <div class="ml-auto user-logo mr-2 ml-4 pointer" style="margin-left: auto">
            <router-link :to="{ name: 'setting-index' }">
              <img v-if="logo" :src="logo" alt=""/>
              <img v-else alt="" src="@/images/agent/default.png"/>
            </router-link>
          </div>
          <div class="pointer">
            <router-link :to="{ name: 'setting-index' }" class="text-black">
              {{ userFIO }}
            </router-link>
          </div>
          <div class="ml-2">
            <user-notification/>
          </div>
          <button
            v-tooltip="'Выйти из системы'"
            class="ml-6 cursor-pointer mr-4"
            @click="logout()"
          >
            <i class="pi pi-sign-out"/>
          </button>

        </div>
      </div>
    </div>
    <sipuni-notifications />
  </header>
</template>

<script>

import AuthorizationService from "@/js/api/Base/AuthorizationService";
import UserNotification from "@app/components/Business/Notification/UserNotification.vue";
import SipuniNotifications from "@app/components/Business/Notification/SipuniNotifications.vue";

export default {
  name: "Header",
  components: {SipuniNotifications, UserNotification},
  data() {
    return {
      searchQuery: null,
      logo: null,
    }
  },
  created() {
    this.logo = this.$store.getters["user/logo"] ?? null;
  },
  computed: {
    userFIO() {
      return this.$store.getters["user/fioStr"] ?? '';
    },
  },
  methods: {
    openMenu() {
      document.body.classList.add('open-menu');
    },
    closeMenu() {
      document.body.classList.remove('open-menu');
    },
    toggleMenu() {
      if (document.body.classList.contains('open-menu')) {
        this.closeMenu();
        return;
      }
      this.openMenu();
    },
    logout() {
      AuthorizationService.logout().then(() => {
        window.location.href = '/'
      });
    },
  }
}
</script>

<style lang="scss" scoped>
.app-header {
  &-wrapper {
    margin-bottom: 96px;
  }

  &-block {
    min-height: 50px;
    background-color: #fff;
    border-bottom: 1px solid rgba(38, 38, 38, .08);
    margin-bottom: -50px;
  }

  &-content {
    display: flex;
    align-items: center;
    height: 50px;
  }

  &__logo {
    display: flex;
    align-items: center;
    margin-left: 20px;

    .brand-name {
      font-size: 30px;
      margin-left: 10px;

      &__first {
        font-weight: 900;
        color: rgb(var(--color-primary))
      }

      &__second {
        font-weight: 200;
        color: rgb(var(--color-black))
      }
    }

    img {
      width: auto;
      height: 32px;
      overflow: visible;
    }
  }

  .user-logo {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    overflow: hidden;

    img {
      width: 100%;
    }
  }
}

@media (min-width: 736px) {
  .app-header {

    &__logo {
      display: flex;
      align-items: center;
      margin-left: 0;
    }
  }
}

@media (min-width: 736px) and (max-width: 1359.98px) {
}

@media (min-width: 1360px) {
  .app-header-content {
    max-width: 95%;
    width: 95%;
    margin: 0 auto;
  }
}

@media (min-width: 1024px) and (max-width: 1359.98px) {
  .app-header-content {
    max-width: 90%;
    width: 90%;
    /*max-width: 960px;
    width: 960px;*/
    margin: 0 auto;
  }
}

.top-navbar-burger {
  color: var(--color-white);
  width: 50px;
  height: 50px;
  display: none;
}

@media (max-width: 1023.98px) {

  .top-navbar-burger {
    display: block;
  }

  #burger-menu {
    display: flex;
    width: 30px;
    height: 20px;
    position: relative;
    transform: rotate(0deg);
    transition: .5s ease-in-out;
    cursor: pointer;

    span {
      display: block;
      position: absolute;
      height: 3px;
      width: 100%;
      background: rgb(var(--color-black));
      border-radius: 4px;
      opacity: 1;
      left: 0;
      transform: rotate(0deg);
      transition: .25s ease-in-out;

      &:nth-child(1) {
        top: 0;
      }

      &:nth-child(2) {
        top: 10px;
      }

      &:nth-child(3) {
        top: 20px;
      }
    }
  }
}

.open-menu {
  #burger-menu {
    span:nth-child(1) {
      top: 10px;
      transform: rotate(135deg);
    }

    span:nth-child(2) {
      opacity: 0;
      left: -60px;
    }

    span:nth-child(3) {
      top: 10px;
      transform: rotate(-135deg);
    }
  }
}
</style>

