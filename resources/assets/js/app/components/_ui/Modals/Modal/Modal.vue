<template>
  <transition name="fade">
    <div v-if="showModal" :class="{__blur: blur}" class="modal">
      <div :class="['modal-width-' + size, 'position-' + position]" class="modal-wrapper">
        <div
          v-if="$slots['customBody']"
          v-click-outside="onClickOutsideModal"
          class="1"
        >
          <slot name="customBody"></slot>
        </div>
        <template v-else>
          <template
            v-if="$slots['popup']"
            v-click-outside="onClickOutsideModal"
          >
            <slot name="popup"></slot>
          </template>
          <div
            v-else
            v-click-outside="onClickOutsideModal"
            class="modal-content"
          >
            <button
              v-if="leftClose"
              class="close-left"
              type="button"
              @click="hide()"
            >
              <i class="pi pi-times" />
            </button>
            <div v-if="$slots['title']" class="modal-header">
              <h5 :class="[title.align]" class="modal-title">
                <slot name="title"></slot>
              </h5>
              <button class="close" type="button" @click="hide">
                <i class="pi pi-times" />
              </button>
            </div>
            <div
              :class="{'modal-body__scroll':scrollable}"
              class="modal-body"
            >
              <slot name="body"></slot>
            </div>
            <div v-if="$slots['footer']" class="modal-footer">
              <slot name="footer"></slot>
            </div>
          </div>
        </template>
      </div>
    </div>
  </transition>
</template>

<script>
import vClickOutside from 'v-click-outside';
import SvgX from "@app/components/svg/SvgX.vue";

export default {
  name: 'Modal',
  components: {SvgX},
  props: {
    historyMode: {
      default: false
    },
    scrollable: {
      default: true
    },
    path: {
      require: false,
      default: 'modal'
    },
    title: {
      type: Object,
      default: () => {
        return {
          align: '_left'
        }
      }
    },
    header: {
      default: true
    },
    clickOutside: {
      default: true
    },
    blur: {
      default: true
    },
    size: {
      default: 'md'
    },
    position: {
      default: 'center'
    },
    leftClose: {
      default: false
    },
  },
  data() {
    return {
      showModal: false,
      parentRoute: null,
      parentBeforeEach: null
    };
  },
  directives: {
    clickOutside: vClickOutside.directive,
  },
  created() {
    if (this.historyMode) {
      this.setParentBeforeEach();
      this.createRoute();
      this.setParentRoute();
    }
  },
  computed: {
    routePath() {
      return this.$route.path + '/modal/' + this.path;
    },
    parentChange() {
      return this.$route.path !== this.parentRoute;
    },
  },
  methods: {
    setParentBeforeEach() {
      this.parentBeforeEach = this.$router.beforeHooks[0];
    },
    setParentRoute() {
      this.parentRoute = this.$route.path;
    },
    createRoute() {
      this.$router.addRoute(this.$route.name, {
        component: this.$el,
        path: this.routePath,
        name: this.$route.name + '-modal-' + this.path,
      });

      this.$router.beforeEach((to, from, next) => {
        if (to.path === this.routePath) {
          this.showModal = true;
          next();
        }
        this.parentBeforeEach(to, from, next);
      })
    },

    onClickOutsideModal() {
      if (this.clickOutside) {
        this.hide();
      }
    },
    show() {
      if (this.historyMode) {
        if (this.parentChange) {
          this.setParentRoute();
          this.createRoute();
        }
        this.$router.push({path: this.routePath});
      }
      this.showModal = true;
      this.$emit('show')
      document.body.classList.add('no-scroll')
    },
    hide() {
      if (this.historyMode) {
        this.$router.go(-1);
      }
      this.showModal = false;
      this.$emit('hide')
      document.body.classList.remove('no-scroll')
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
