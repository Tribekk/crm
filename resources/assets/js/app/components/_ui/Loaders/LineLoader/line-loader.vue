<template>
    <keep-alive>
      <div class="loader">
        <div class="loader__element"></div>
      </div>
    </keep-alive>
</template>
<script>
    export default {
        name : "LineLoader"
    }
</script>

<style scoped>

.loader {
  background-color: inherit;
  overflow: hidden;
  width: 100%;
  height: 5px;
  position: relative;
  top: 0; left: 0;
  display: flex;
  align-items: center;
  align-content: center;
  justify-content: flex-start;
}

.loader__element {
  height: 5px;
  width: 100%;
  background-color: rgb(var(--color-background));

}

.loader__element:before {
  content: '';
  display: block;
  background: rgb(245,47,169);
  background: linear-gradient(90deg, rgba(245,47,169,1) 0%, rgba(25,190,244,1) 100%);
  height: 5px;
  width: 0;
  animation: getWidth 3s ease-in infinite;
}

@keyframes getWidth {
  100% { width: 100%; }
}

</style>
