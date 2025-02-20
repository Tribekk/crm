<template>
  <div></div>
</template>

<script>
export default {
  name: "Index",
  created() {
    const name = localStorage.getItem('analytics.name') ?? 'created-bids'
    this.$router.push({name})
  },
}
</script>
