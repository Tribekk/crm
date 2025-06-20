<template>
  <header class="app-header no-print">
    <div class="app-header-wrapper">
      <div class="app-header-block">
        <div class="app-header-content">
          <div class="top-navbar-burger p-5 mr-4">
            <div
              id="burger-menu"
              :class="{ open: isMenuOpen }"
              @click="$emit('toggle-menu')"
              v-tooltip="'Открыть меню'"
            >
              <i class="pi pi-ellipsis-v" />
            </div>
          </div>
          <a id="link-main" class="app-header__logo" href="/app" title="Главная страница">
            <img alt="" src="@/images/logo/logo.png" />
          </a>
          <div class="ml-auto user-logo mr-2 ml-4 pointer">
            <router-link :to="{ name: 'setting-index' }">
              <img v-if="logo" :src="logo" alt="" />
              <img v-else alt="" src="@/images/agent/default.png" />
            </router-link>
          </div>
          <div class="pointer">
            <router-link :to="{ name: 'setting-index' }" class="text-black">
              {{ userFIO }}
            </router-link>
          </div>
          <div class="ml-2">
            <user-notification />
          </div>
          <button
            v-tooltip="'Выйти из системы'"
            class="ml-6 cursor-pointer mr-4"
            @click="logout()"
          >
            <i class="pi pi-sign-out" />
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
  components: { UserNotification, SipuniNotifications },
  props: {
    isMenuOpen: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      searchQuery: null,
      logo: null,
    };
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
    logout() {
      AuthorizationService.logout().then(() => {
        window.location.href = '/';
      });
    },
  }
};
</script>

<style lang="scss" scoped>
.app-header {
  &-wrapper {
    margin-bottom: 96px;
  }

  &-block {
    min-height: 50px;
    background-color: #fff;
    border-bottom: 1px solid rgba(38, 38, 38, 0.08);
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

.top-navbar-burger {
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
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 20px;
    position: relative;
    cursor: pointer;
    transition: transform 0.3s ease;

    i {
      font-size: 18px;
      color: rgb(var(--color-black));
    }

    &.open i {
      transform: rotate(90deg);
    }
  }
}
</style>
