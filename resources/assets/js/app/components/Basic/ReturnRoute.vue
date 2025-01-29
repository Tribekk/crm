<template>
  <router-link
    :aria-label="title"
    :to="{ name: route }"
    class="text-black my-4 inline-block"
    tabindex="0"
  >
    <div>
      <i class="pi pi-angle-left inline-block vertical-align-middle mr-2"></i>
      <span class="mt-1 inline-block vertical-align-middle">{{ title }}</span>
    </div>
  </router-link>
</template>

<script>
export default {
  name: "ReturnRoute",
  props: {
    route: {
      type: String,
      required: true,
    },
    title: {
      type: String,
      required: false,
      default: 'Назад',
    },
  },
}
</script>

