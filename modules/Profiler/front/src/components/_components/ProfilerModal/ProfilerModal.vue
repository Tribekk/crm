<template>
  <transition name="fade">
    <div v-if="showModal" class="modal" :class="{__blur: blur, scroll: !innerScroll}">
      <div class="modal-wrapper">
        <div v-click-outside="onClickOutsideModal" class="modal-content">
          <div class="modal-header">
            <h5 :class="titleClass">
              <slot name="title"></slot>
            </h5>
            <button @click="hide" type="button" class="close">
              <span>×</span>
            </button>
          </div>
          <div class="modal-body">
            <div :class="{'modal-body-scroll': innerScroll}">
              <slot name="body"></slot>
            </div>
          </div>
          <div
            v-if=hasFooterSlot
            :class="footerClass"
            class="modal-footer"
          >
            <slot name="footer"></slot>
          </div>
        </div>
      </div>
    </div>
  </transition>
</template>

<script>
import vClickOutside from 'v-click-outside';

export default {
  name: 'ProfilerModal',
  props: {
    historyMode: {
      default: false,
    },
    path: {
      require: false,
      default: 'modal',
    },
    clickOutside: {
      default: true,
    },
    blur: {
      default: true,
    },
    innerScroll: {
      type: Boolean,
      require: false,
      default: false,
    },
    titleClass: {
      require: false,
      default: 'modal-title',
    },
    footerClass: {
      require: false,
      default: 'modal-footer',
    },
  },
  data() {
    return {
      showModal: false,
      parentRoute: null,
      parentBeforeEach: null,
    };
  },
  directives: {
    clickOutside: vClickOutside.directive,
  },
  created() {
    if (this.historyMode && this.$route) {
      this.setParentBeforeEach();
      this.createRoute();
      this.setParentRoute();
    }
  },
  computed: {
    routePath() {
      return `${this.$route.path}/modal/${this.path}`;
    },
    parentChange() {
      return this.$route.path !== this.parentRoute;
    },
    hasFooterSlot() {
      return !!this.$slots.footer
    }
  },
  methods: {
    setParentBeforeEach() {
      // eslint-disable-next-line prefer-destructuring
      this.parentBeforeEach = this.$router.beforeHooks[0];
    },
    setParentRoute() {
      this.parentRoute = this.$route.path;
    },
    createRoute() {
      if (this.$router.addRoute) {
        this.$router.addRoute(this.$route.name, {
          component: this.$el,
          path: this.routePath,
          name: `${this.$route.name}-modal-${this.path}`,
        });
      }
      if (this.$router.beforeEach) {
        this.$router.beforeEach((to, from, next) => {
          if (to.path === this.routePath) {
            this.showModal = true;
            next();
          }
          this.parentBeforeEach(to, from, next);
        });
      }
    },
    
    onClickOutsideModal() {
      if (this.clickOutside) {
        this.hide();
      }
    },
    show() {
      if (this.historyMode && this.$route) {
        if (this.parentChange) {
          this.setParentRoute();
          this.createRoute();
        }
        this.$router.push({ path: this.routePath });
      }
      this.showModal = true;
      this.$emit('show');
    },
    hide() {
      if (this.historyMode && this.$route) {
        this.$router.go(-1);
      }
      this.showModal = false;
      this.$emit('hide');
    },
  },
  watch: {
    '$route'(to, from) {
      if (this.historyMode && from.path === this.routePath) {
        this.showModal = false;
      }
    },
  },
};
</script>

<style lang="scss" scoped>
@import "style";
</style>
