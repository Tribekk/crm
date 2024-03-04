<template>
  <header class="app-header">
    <div class="app-header-wrapper">
      <div class="app-header-block">
        <div class="app-header-content">
          <div class="top-navbar-burger">
            <div @click="toggleMenu" id="burger-menu">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>
          <a title="PRIZMA, главная страница" class="app-header__logo" id="link-main" href="/app">
            <img src="@/images/logo/prizma.png" alt=""/>
          </a>
          <div style="margin-left: auto"  class="ml-auto user-logo mr-2 ml-4 pointer">
            <router-link :to="{ name: 'setting-index' }">
              <img v-if="logo" :src="logo" alt=""/>
              <img v-else src="@/images/agent/default.png" alt=""/>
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
            class="ml-2 cursor-pointer"
            title="Выйти"
            @click="logout()"
          >
            <svg width="32" height="32" viewBox="0 0 32 32" fill="#000" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M17 8H11C9.34315 8 8 9.34315 8 11V21C8 22.6569 9.34315 24 11 24H17H18C18.5523 24 19 23.5523 19 23C19 22.4477 18.5523 22 18 22H17H11C10.4477 22 10 21.5523 10 21V11C10 10.4477 10.4477 10 11 10H17H18C18.5523 10 19 9.55228 19 9C19 8.44772 18.5523 8 18 8H17ZM17 15C16.4477 15 16 15.4477 16 16C16 16.5523 16.4477 17 17 17H22.6514L21.0431 18.6083C20.6526 18.9989 20.6526 19.632 21.0431 20.0226C21.4336 20.4131 22.0668 20.4131 22.4573 20.0226L25.6994 16.7805C25.8768 16.603 25.9737 16.3754 25.9898 16.1433C25.9965 16.0965 26 16.0486 26 16C26 15.9488 25.9962 15.8985 25.9887 15.8494C25.9619 15.637 25.8669 15.4315 25.7038 15.2683L22.4617 12.0263C22.0712 11.6358 21.438 11.6358 21.0475 12.0263C20.657 12.4168 20.657 13.05 21.0475 13.4405L22.607 15H17Z"></path>
            </svg>
          </button>

        </div>
      </div>
    </div>
  </header>
</template>

<script>

import AuthorizationService from "@/js/api/Base/AuthorizationService";
import UserNotification from "@app/components/Business/Notification/UserNotification.vue";

export default {
  name: "Header",
  components: {UserNotification},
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

<style scoped lang="scss">
.app-header {
  &-wrapper {
    margin-bottom: 96px;
  }

  &-block {
    min-height: 64px;
    background-color: #fff;
    border-bottom: 1px solid rgba(38, 38, 38, .08);
    margin-bottom: -64px;
  }

  &-content {
    display: flex;
    align-items: center;
    height: 63px;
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
      height: 50px;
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
  .app-header-content {
    max-width: 90%;
    width: 90%;
    /*width: 608px;
    max-width: 608px;*/
    margin: 0 auto;
  }
}

@media (min-width: 1360px) {
  .app-header-content {
    max-width: 1312px;
    width: 1312px;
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
  padding-left: 20px;
}

@media (max-width: 1023.98px) {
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

