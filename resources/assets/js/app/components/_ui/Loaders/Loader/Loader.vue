<template>
  <div :class="[backgroundTheme, mode]" class="spinner-block">
    <svg :height="height" :width="width" class="spinner" viewBox="0 0 50 50">
      <circle class="path" cx="25" cy="25" fill="none" r="20" stroke-width="5"></circle>
    </svg>
  </div>
</template>

<script>
export default {
  name: 'Loader',
  props: {
    mode: {
      default: 'mode_absolute',
    },
    background: {
      default: false,
    },
    backgroundTheme: {
      default: '_background_default',
    },
    width: {
      default: '50',
    },
    height: {
      default: '50',
    },
  },
};
</script>

<style lang="scss" scoped>

.spinner-block {
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
  backdrop-filter: blur(3px);

  &.mode_block {
    position: relative;
  }

  &._background_none {
  }

  &._background_default {
  }

  &._background_white {
    background: rgba(255, 255, 255, .8);
  }
}

input ~ .spinner-block {
  border-radius: 0.25rem;
}

.spinner {
  animation: rotate 2s linear infinite;
  z-index: 2;

  & .path {
    stroke: rgba(255, 207, 17, 0.8);
    stroke-linecap: round;
    animation: dash 1.5s ease-in-out infinite;
  }

}

@keyframes rotate {
  100% {
    transform: rotate(360deg);
  }
}

@keyframes dash {
  0% {
    stroke-dasharray: 1, 150;
    stroke-dashoffset: 0;
  }
  50% {
    stroke-dasharray: 90, 150;
    stroke-dashoffset: -35;
  }
  100% {
    stroke-dasharray: 90, 150;
    stroke-dashoffset: -124;
  }
}

</style>
