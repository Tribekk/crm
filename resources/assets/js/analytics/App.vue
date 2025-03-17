<template>
  <div>
    <router-view @load="onLoad"/>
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
      const table = document.getElementById("tableAnalytics");
      if (!table) return
      table.style.height = '100%'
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
