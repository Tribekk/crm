<template>
  <div class="container sm:px-10">
    <div class="login-page min-h-screen block xl:grid grid-cols-2 gap-4">

      <div class="login_main flex-grow-1 hidden xl:flex flex-col min-h-screen">
        <div class="my-auto">
          <div
            class="logo logo_background"
          >
            <img src="@/images/logo/prizma.png" alt="Финансовая группа «Призма»">
          </div>
        </div>
      </div>

      <div class="flex-grow-1 h-screen xl:h-auto flex py-5 xl:py-0 my-0 ms:my-10 xl:my-0">
        <div class="sm:my-auto mx-auto xl:ml-20 xl:bg-transparent px-5 sm:px-8 py-8 xl:p-0 rounded-md shadow-md xl:shadow-none sm:w-3/5 lg:w-2/4 xl:w-auto">
          <router-view/>
        </div>
      </div>

    </div>
  </div>
</template>

<script>

export default {
  name: 'AppIndex',
  created() {
    document.body.classList.add('login');
  },
};
</script>

<style lang="scss">
@import './main.scss';
</style>
