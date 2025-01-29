<template>
  <svg
    fill="currentColor" height="24px" stroke="currentColor" viewBox="0 0 24 24" width="24px"
  >
    <path class="sort-arrow" d="M3 11H15V13H3M3 18V16H21V18M3 6H9V8H3Z"></path>
  </svg>
</template>

<script>
export default {
  name: 'SvgLineSort',
  props: {
    sort: {
      default: 'desc'
    }
  }
};
</script>
<style lang="scss" scoped>

</style>
