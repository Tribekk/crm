<template>
  <div class="p-4 flex flex-col w-full">
    <div class="deal-history flex-grow-1">
      <div>Перевод в черновик</div>
    </div>
    <div class="input-block">
      <yo-text
        value="asd"
      />
    </div>
  </div>
</template>
<script>
import YoText from "@app/components/_ui/YoText.vue";

export default {
  name: "RightBlock",
  components: {YoText}
}
</script>
<style scoped lang="scss">

</style>
