<template>
  <div class="main-menu flex items-center py-2 px-6 gap-6">
    <a href="/app" title="Главная страница" class="logo">
      <img alt="" src="@/images/logo/logo.png">
    </a>
    <div class="menu-items">
      <button
        v-for="item in items"
        v-if="(item.isShow ?? true) === true"
        @click.prevent="go(item.name)"
        :class="['button-tab', 'mr-1', 'mb-1', { 'is-active': isCurrent(item.name) }]"
      >
        {{ item.title }}
      </button>
    </div>
  </div>
</template>

<script>

import {remember} from "@/js/api/utils/storage";

export default {
  name: "AnalyticsMenu",
  props: {
    items: {
      type: Array,
      required: true
    }
  },
  methods: {
    isCurrent(name) {
      return this.$route.name === name
    },
    go(name) {
      remember('analytics.name', name)
      this.$router.push({name})
    },
  },
}
</script>

<style scoped lang="scss">
@import "@/scss/redesign/theme";
.button-tab {
  padding: 0.45rem 1rem;
  font-size: 0.875rem;
  font-weight: 500;
  border-radius: 0.5rem;
  background-color: $gray-soft;
  color: $text-main;
  transition: background-color 0.2s ease;

  &:hover {
    background-color: darken($gray-soft, 5%);
  }

  &.is-active {
    background-color: $blue-soft;
    font-weight: 600;
  }
}


</style>
