<template>
  <div>
    <analytics-menu />
    <div class="p-4">
      <router-view/>
    </div>
  </div>
</template>

<script>
import AnalyticsMenu from "@analytics/components/AnalyticsMenu.vue";

export default {
  name: 'AppIndex',
  components: {
    AnalyticsMenu,
  },
  created() {
    // document.body.classList.add('login');
  },
};
</script>

<style lang="scss">
@import './main.scss';
</style>
