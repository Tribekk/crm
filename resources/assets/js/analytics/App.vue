<template>
  <div>
    <analytics-menu />
    <div class="p-4">
      <router-view @load="onLoad"/>
    </div>
  </div>
</template>

<script>
import AnalyticsMenu from "@analytics/components/AnalyticsMenu.vue";
import Vue from "vue";

export default {
  name: 'AppIndex',
  components: {
    AnalyticsMenu,
  },
  mounted() {
    this.setTableAnalyticsHeight()
  },
  created() {
    window.addEventListener("resize", this.setTableAnalyticsHeight);
  },
  methods: {
    onLoad() {
      Vue.nextTick(() => this.setTableAnalyticsHeight())
    },
    setTableAnalyticsHeight() {
      document.getElementById("tableAnalytics").style.height = '100%'
      const table = document.getElementById("tableAnalytics");
      if (!table) return
      const screen = document.body.clientHeight;
      const offsetTop = document.getElementById("tableAnalytics").offsetTop
        + document.body.scrollTop + 16
      const height = screen - offsetTop;
      const currentHeight = document.getElementById("tableAnalytics").offsetHeight
      if (currentHeight > height) {
        document.getElementById("tableAnalytics").style.height = `${height}px`;
      }
    },
  },
};
</script>

<style lang="scss">
@import './main.scss';
</style>
