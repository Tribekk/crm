<template>
  <div class="support-container" id="supportModal">
    <div class="support-modal" v-click-outside="$support.hide()">
      <div class="flex items-center p-5">
        <h2 class="font-medium text-2xl mr-auto">
          Помощь
        </h2>
        <div @click="$support.hide()" class="ml-auto cursor-pointer">
          <svg-x class="lucide"/>
        </div>
      </div>
      <div class="flex">
        <div class="flex">
          <div class="flex items-center px-3 py-2 font-medium text-base">
            <svg-x class="lucide"/>
            Написать в чат
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import SvgX from "@app/components/svg/SvgX.vue";
import vClickOutside from 'v-click-outside';

export default {
  name: "Support",
  components: {SvgX},
  directives: {
    clickOutside: vClickOutside.directive,
  },
  created() {

  },
  beforeMount() {
    document.body.appendChild(this.$el);
  },
  methods: {}
}
</script>

<style lang="scss" scoped>

.support-container {
  background-color: rgba(0, 0, 0, 0.4);
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  width: 100%;
  height: 100%;
  display: block;
  z-index: 70000;
  backdrop-filter: blur(2px);

}

.support-modal {
  position: fixed;
  background: rgb(var(--color-white));
  bottom: 0;
  box-shadow: 0 3px 24px rgb(0 0 0 / 16%);
  display: block;
  left: 0;
  overflow-x: hidden;
  overflow-y: scroll;
  padding: 0;
  top: 0;
  z-index: 800;
}

@media (min-width: 1024px) {
  .support-modal {
    left: auto;
    min-width: 33rem;
    right: 0;
  }

}
</style>
