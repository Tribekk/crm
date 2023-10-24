<template>
  <div class="page-body__component">
    <div class="page-body-wrapper">
      <div class="page-head">
        <div class="page-head_title">
          <h2>Ваши куки</h2>
        </div>
      </div>
      <div class="content-wrapper">
        <h5>Theme - {{ getTheme() }}</h5>
        
        <h5>All:</h5>
        {{ getCookies() }}
      </div>
    </div>
  </div>
</template>

<script>
import Cookies from 'js-cookie';
export default {
  name: 'CheckCookie',
  methods:{
    getCookies(){
      return Cookies.get();
    },
    getTheme(){
      return Cookies.get('theme');
    }
  }
};
</script>

<style scoped>

</style>
