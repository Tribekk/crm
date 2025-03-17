<template>
  <div class="content">
    <label class="alert">Нет доступа к данной странице</label>
  </div>
</template>

<script>
export default {
  name: 'Error403',
};
</script>

<style lang="scss" scoped>
.alert {
  position: absolute;
  top: 50%;
  left: 0;
  width: 100%;
  text-align: center;
}
</style>

