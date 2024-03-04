<template>
  <div class="yo-badge-wrapper">
    <span
      v-if="amount > 0"
      class="yo-badge">{{ amount }}</span>
    <slot></slot>
  </div>
</template>

<script>
export default {
  name: "YoCornerBadge",
  props: {
    amount: {
      default: 0
    }
  }
}
</script>

<style lang="scss" scoped>
.yo-badge-wrapper {
  position: relative;

  .yo-badge {
    width: 20px;
    height: 20px;
    position: absolute;
    right: -10px;
    top: -10px;
    text-align: center;
    background: var(--color-primary);
    color: rgb(var(--text-primary));
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    padding: 12px;
  }
}
</style>
