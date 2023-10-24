<template>
  <div class="result-not-found">
    <img v-if="icon==='box'" class="result-not-found__image" src="@/images/icons/empty-box.png">
    <img v-if="icon==='docs'" class="result-not-found__image" src="@/images/icons/documents-not-found.png">

    <h3 class="result-not-found__title">
      {{ message }}
    </h3>
  </div>
</template>

<script>
export default {
  name: "YoTableResultNotFound",
  props: {
    message: {
      type: String,
      default: 'По вашему запросу ничего не нашлось'
    },
    icon: {
      type: String,
      default: 'box'
    }
  }
}
</script>

<style lang="scss" scoped>
.result-not-found {
  margin-top: 30px;
  display: flex;
  flex-direction: column;
  align-items: center;

  .result-not-found__image {
    width: 200px;
  }

  .result-not-found__title {
    color: var(--color-gray-500);
  }
}

</style>
