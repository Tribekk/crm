<template>
  <svg
    :class="[sort === 'asc' ? '_asc' : '_desc']"
    fill="currentColor" height="24px" stroke="currentColor" viewBox="0 0 24 24" width="24px"
  >
    <path class="sort-arrow" d="M6 7L8 10H4L6 7ZM6 7V17" stroke-linecap="round"
          stroke-linejoin="round" stroke-width="1.5"/>
    <g class="direction">
      <path d="M18 13H13" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
      <path d="M20 17H13" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
      <path d="M16 9H13" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
    </g>
  </svg>
</template>

<script>
export default {
  name: 'SvgSort',
  props: {
    sort: {
      default: 'desc'
    }
  }
};
</script>
<style lang="scss" scoped>
.sort-arrow {
  transform-origin: 25% 50%;
  transition: transform .5s;
}

.direction {
  transform-origin: 25% 50%;
  transition: transform .5s;
}

._asc {
  .sort-arrow {
    transform: rotate(0deg)
  }

  .direction {
    transform: scale(1, 1);
  }
}

._desc {
  .sort-arrow {
    transform: rotate(180deg)
  }

  .direction {
    transform: scale(1, -1);
  }
}
</style>
