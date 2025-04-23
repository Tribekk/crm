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
        :class="{'btn-primary': isCurrent(item.name), 'btn-outline-secondary': !isCurrent(item.name)}"
        class="btn btn-sm m-1 "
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
