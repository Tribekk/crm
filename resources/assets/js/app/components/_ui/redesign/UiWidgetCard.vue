<template>
  <div :class="['ui-widget-card', bgClass, customClass]">
    <div class="widget-card-content">
      <slot />
    </div>
  </div>
</template>

<script>
const bgVariants = [
  'bg-green-soft',
  'bg-blue-soft',
  'bg-purple-soft',
  'bg-pink-soft',
  'bg-lavender-soft',
  'bg-gray-soft'
];

export default {
  name: "UiWidgetCard",
  props: {
    customClass: {
      type: String,
      default: '',
    },
    bg: {
      type: String,
      default: '',
    }
  },
  data() {
    return {
      randomBg: bgVariants[Math.floor(Math.random() * bgVariants.length)]
    };
  },
  computed: {
    bgClass() {
      return this.bg || this.randomBg;
    }
  }
}
</script>

<style lang="scss">
@import "@/scss/redesign/theme";

.bg-green-soft     { background-color: $green-soft; }
.bg-blue-soft      { background-color: $blue-soft; }
.bg-purple-soft    { background-color: $purple-soft; }
.bg-pink-soft      { background-color: $pink-soft; }
.bg-lavender-soft  { background-color: $lavender-soft; }
.bg-gray-soft      { background-color: $gray-soft; }

.ui-widget-card {
  // backdrop-filter: blur(12px);
  border-radius: 1rem;
  padding: 1rem;
  box-shadow: $shadow-soft;
  transition: box-shadow 0.2s ease, transform 0.2s ease;
  overflow: hidden;
  overflow-y: auto;

  &:hover {
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    // transform: translateY(-2px);
  }

  @media (max-width: 640px) {
    padding: 0.75rem;
    border-radius: 0.75rem;
  }
}
</style>
