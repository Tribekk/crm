<template>
  <div>
    <div
      v-if="isNewBid"
      class="success-create"
    >
      <img
        src="@/images/illustrations/success-3d.png"
        class="success-image"
      >
      <h2 class="font-medium text-2xl mt-6">
        Заявка отправлена на рассмотрение
      </h2>
    </div>
  </div>
</template>

<script>

export default {
  name: "Card",
  data() {
    return {
      isNewBid: false,
    }
  },
  created() {
    if (this.$route.query.new) {
      this.isNewBid = true;
    }
  }
}
</script>

<style scoped lang="scss">
.success-create {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-top: 30px;

  .success-image {
    width: 200px;
  }
}
</style>
