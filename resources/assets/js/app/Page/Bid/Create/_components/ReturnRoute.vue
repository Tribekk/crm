<template>
  <router-link
    tabindex="0"
    :aria-label="title"
    class="create-bid-dashboard-link"
    :to="{ name: route }"
  >
    <span
      aria-hidden="true"
      class="create-bid-dashboard-link__back"
    >
      <svg focusable="false" width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path
        fill-rule="evenodd" clip-rule="evenodd"
        d="M14.121 8.707a1 1 0 0 0-1.414-1.414L8 12l4.707 4.707a1 1 0 0 0 1.414-1.414L10.828 12l3.293-3.293Z"></path>
      </svg>
    </span>
    <span class="create-bid-dashboard-link__title mt-1">
      {{ title }}
    </span>
  </router-link>
</template>

<script>
export default {
  name: "ReturnRoute",
  props: {
    route: {
      type: String,
      required: false,
      default: 'create-bid',
    },
    title: {
      type: String,
      required: false,
      default: 'В каталог',
    },
  },
}
</script>

<style lang="scss" scoped>

.create-bid-dashboard-link {
  display: inline-flex;
  align-items: center;
  padding: 0;
  cursor: pointer;
  outline: none;
  text-decoration: none;
  color: rgb(38, 38, 38);
  background-color: transparent;
  max-width: 100%;
  margin: 16px 16px 8px 0;

  &__title {
    text-align: left;
    font-weight: 400;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
    color: rgb(38, 38, 38);
  }

  &__back {
    text-decoration: none;
    display: inline-block;
    position: relative;
    overflow: hidden;
    box-sizing: content-box;
    vertical-align: text-top;
    flex: 0 0 auto;
    width: 20px;
    height: 20px;
    margin-right: 8px;
  }
}
</style>
