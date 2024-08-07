<template>
  <keep-alive>
    <div class="loader-block" id="loader">
      <div class="loader-wrapper">
        <span class="loader"></span>
      </div>
      <div v-if="message" class="loader-message">{{ message }}</div>
    </div>
  </keep-alive>
</template>
<script>
export default {
  name: "Loader",
  data() {
    return {
      message: null,
    }
  },
  beforeMount() {
    document.body.appendChild(this.$el);
  },
  methods: {
    setMessage(message) {
      this.message = message;
    }
  }
}
</script>

<style lang="scss" scoped>
.loader {
  width: 48px !important;
  height: 48px;
  background: rgb(249,22,166);
  background: radial-gradient(circle, rgba(109,194,243,1) 0%, rgba(249,22,166,1) 100%);
  display: inline-block;
  border-radius: 50%;
  box-sizing: border-box;
  animation: animloader 1s ease-in infinite;
}

@keyframes animloader {
  0% {
    transform: scale(0);
    opacity: 1;
  }
  100% {
    transform: scale(1);
    opacity: 0;
  }
}

.loader-block {
  position: fixed;
  z-index: 99999;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  background: rgba(10, 10, 10, 0.5);

  .loader-message {
    padding: 10px;
    background: #616161;
    color: white;
    border-radius: 5px;
    margin-top: 20px;
  }
}

.loader-wrapper{
  display: inline-block;
  position: relative;
  width: 80px;
  height: 80px;
}
</style>
