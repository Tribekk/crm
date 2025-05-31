<template>
  <div :class="['ui-widget-card', bgClass, customClass]">
    <slot />
  </div>
</template>

<script>
const bgVariants = [
  'bg-green-soft',
  'bg-blue-soft',
  'bg-purple-soft',
  'bg-yellow-soft',
  'bg-pink-soft'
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
@import "../../../scss/redesign/theme";
@import "../../../../../scss/redesign/theme";

.bg-green-soft  { background-color: $green-soft; }
.bg-blue-soft   { background-color: $blue-soft; }
.bg-purple-soft { background-color: $purple-soft; }
.bg-yellow-soft { background-color: $yellow-soft; }
.bg-pink-soft   { background-color: $pink-soft; }

.ui-widget-card {
  backdrop-filter: blur(12px);
  border-radius: 1rem;
  padding: 1rem;
  box-shadow: $shadow-soft;
  transition: box-shadow 0.2s ease, transform 0.2s ease;
  overflow: hidden;

  &:hover {
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.06);
    transform: translateY(-2px);
  }

  @media (max-width: 640px) {
    padding: 0.75rem;
    border-radius: 0.75rem;
  }
}
</style>
