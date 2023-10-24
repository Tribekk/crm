<template>
  <li
    :class="{ 'is-active': active }">
    <router-link
      v-bind="$attrs"
      v-on="$listeners"
    >
      <slot />
    </router-link>
  </li>
</template>

<script>
export default {
  name: "YoBreadcrumbItem",
  props: {
    active: Boolean
  }
}
</script>

<style scoped>

</style>
