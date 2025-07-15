<template>
  <div class="page-layout" :class="{ 'menu-open': isMenuOpen }">
    <app-header
      :is-menu-open="isMenuOpen"
      @toggle-menu="toggleMenu"
    />

    <main class="main-section">
      <app-menu
        :is-menu-open="isMenuOpen"
        @close-menu="closeMenu"
      />
      <div
        :class="classes"
        class="page-content"
      >
        <router-view />
      </div>
    </main>

    <overlay v-if="isMenuOpen" @click="closeMenu" />
  </div>
</template>

<script>
import AppHeader from "@app/components/Page/AppHeader.vue";
import AppMenu from "@app/components/Page/AppMenu";
import Overlay from "@app/Overlay.vue";
import {mapActions, mapMutations} from "vuex";

export default {
  name: 'BasePage',
  components: {
    Overlay,
    AppMenu,
    AppHeader,
  },
  data() {
    return {
      isMenuOpen: false,
    };
  },
  computed: {
    classes() {
      return {
        'overflow-x-auto': this.$route.name === 'crm-deals'
      }
    }
  },
  watch: {
    $route() {
      this.closeMenu();
    }
  },
  created() {
    document.documentElement.classList.add('design-v2');
    document.body.classList.add('bg_gray');
    this.load();
  },
  methods: {
    ...mapActions({
      loadBoards: 'list/loadBoards',
      loadUserGroupByDepartment: 'list/loadUserGroupByDepartment',
      loadTaskTypes: 'list/loadTaskTypes',
    }),
    async load() {
      this.$loader.show()
      Promise.all([
        this.loadBoards(),
        this.loadUserGroupByDepartment(),
        this.loadTaskTypes(),
      ]).then(async () => {
        this.$loader.hide()
      })
    },
    toggleMenu() {
      this.isMenuOpen = !this.isMenuOpen;
    },
    closeMenu() {
      this.isMenuOpen = false;
    }
  }
};
</script>

<style lang="scss" scoped>
.page-layout {
  display: flex;
  flex-direction: column;
  height: 100vh;
  font-family: 'Inter', sans-serif;
  color: #1a1a1a;

  &.menu-open {
    overflow: hidden; // предотвратить скролл при открытом меню
  }
}

.main-section {
  display: flex;
  flex: 1;
  overflow: hidden;
  position: relative;
}

.page-content {
  flex: 1;
  padding: 1.5rem;
  overflow-y: auto;
  position: relative;

  //background-image:
  //  linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)),
  //  url('../../images/main-background.jpg');
  //background-size: cover;
  //background-position: center;
  //background-repeat: no-repeat;
}
</style>
