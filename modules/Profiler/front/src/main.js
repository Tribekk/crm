import Vue from 'vue'
import App from './App.vue'
import { ProfilerService } from '@/components/ProfilerService';

Vue.config.productionTip = false
window.profiler = new ProfilerService();
new Vue({
  render: h => h(App),
}).$mount('#app')
