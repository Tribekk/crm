<template>
  <div class="page">
    <app-header/>
    <main class="page-body">
      <app-menu/>
      <div
        :class="classes"
        class="page-content"
      >
        <transition name="fade">
          <router-view></router-view>
        </transition>
      </div>
    </main>

    <overlay/>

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
  computed: {
    classes() {
      return {
        'overflow-x-auto': this.$route.name === 'crm-deals'
      }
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
  },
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
