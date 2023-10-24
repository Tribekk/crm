import axios from 'axios'

window.axios = axios
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'
axios.defaults.withCredentials = true

import 'floating-vue/dist/style.css'
import "vue-toastification/dist/index.css";
import './bitrix'
import Vue from 'vue';
import router from '@app/router';
import App from '@app/App.vue';
import Server from '@app/util/Server';
import {applyTheme} from '@app/util/ThemeProvider';
import Support from './components/Business/Support';
import store from '@app/store/store';
import { VTooltip } from 'floating-vue'
import DropdownFloating from '@app/components/_ui/DropdownFloating/Dropdown.vue'
import GlobalBrandLoaderCircle from '@app/components/_ui/Loaders/GlobalBrandLoaderCircle/index'
import Toast from "vue-toastification";
import VueCurrencyInput from 'vue-currency-input'
import Clipboard from 'v-clipboard';
import { isMobile } from 'mobile-device-detect';

import YoBreadcrumb from "@app/components/_ui/YoBreadcrumb/YoBreadcrumb.vue";
import YoBreadcrumbItem from "@app/components/_ui/YoBreadcrumb/YoBreadcrumbItem.vue";

const options = {
  position: "top-right",
  timeout: 2000,
  closeOnClick: true,
  pauseOnFocusLoss: true,
  pauseOnHover: true,
  draggable: true,
  draggablePercent: 0.6,
  showCloseButtonOnHover: false,
  closeButton: "button",
  icon: true,
  rtl: false
};

const pluginOptions = {
  globalOptions: {
    distractionFree: {
      hideCurrencySymbol: true,
    },
    currency: false,
    locale: 'ru',
  }
}

Vue.component('YoBreadcrumb', YoBreadcrumb);
Vue.component('YoBreadcrumbItem', YoBreadcrumbItem);
Vue.use(Toast, options);
Vue.use(Clipboard)
Vue.use(VueCurrencyInput, pluginOptions)

Vue.component('VDropdown', DropdownFloating)
Vue.directive('tooltip', VTooltip);

Vue.prototype.$server = Server;
Vue.prototype.$loader = GlobalBrandLoaderCircle;

Vue.prototype.$support = Support;
Vue.prototype.$isMobile = isMobile;

new Vue({
  el: '#app',
  router,
  store,
  async created() {
    applyTheme();
    this.$store.commit('user/fillUser', window.user);
    //this.$store.dispatch('user/loadNotifications')
    //this.$store.commit('setShowProject', true);
  },
  render: h => h(App),
});

