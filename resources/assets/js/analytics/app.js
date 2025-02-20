import Vue from 'vue';
import router from './router.js'
import App from './App.vue'
import GlobalBrandLoaderCircle from '@/js/components/GlobalBrandLoaderCircle/index'

Vue.prototype.$loader = GlobalBrandLoaderCircle;

new Vue({
  el: '#app',
  router,
  render: h => h(App)
});
