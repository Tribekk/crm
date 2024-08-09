<template>
  <div class="box analytic-box">
    <div class="absolute left-0 right-0 top-0">
      <line-loader v-if="loading"/>
    </div>
    <div class="analytic-box-title">
      <div v-if="title !== null" class="analytic-box-title-text">{{ title }}</div>
      <div v-if="subtitle !== null" class="analytic-box-title-subtext">{{ subtitle }}</div>
    </div>
  </div>
</template>

<script>

import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: "BoxCard",
  components: {LineLoader},
  props: {
    title: {
      default: null
    },
    subtitle: {
      default: null
    },
    loading: {
      default: false
    },
  }
}
</script>

<style scoped lang="scss">
.analytic-box {
  height: 160px;
  overflow: hidden;


  .analytic-box-title {
    display: flex;
    flex-direction: column;
    width: 100%;
    height: 100%;
    align-items: center;
    justify-content: center;
    z-index: 20;

    &-text {
      font-size: 40px;
      font-weight: 500;
      text-align: center;
    }

    &-subtext {
      font-size: 20px;
      font-weight: 300;
      margin-top: 10px;
      color: rgb(var(--color-gray-500));
    }
  }
}

@media (max-width: 768px) {
  .analytic-box {
    height: 120px;

    .analytic-box-title {

      &-text {
        font-size: 34px;
        text-align: center;
      }

      &-subtext {
        font-size: 16px;
        font-weight: 300;
        text-align: center;
      }
    }
  }
}
</style>
