<template>
  <svg
    width="24px" height="24px" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor"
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
