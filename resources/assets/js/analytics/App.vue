<template>
  <div>
    <analytic-menu />
    <router-view/>
  </div>
</template>

<script>
import AnalyticMenu from "@analytics/components/AnalyticMenu.vue";

export default {
  name: 'AppIndex',
  components: {
    AnalyticMenu,
  },
  created() {
    // document.body.classList.add('login');
  },
};
</script>

<style lang="scss">
@import './main.scss';
</style>
