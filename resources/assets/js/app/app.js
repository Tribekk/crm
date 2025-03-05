import axios from 'axios'
import 'floating-vue/dist/style.css'
import "vue-toastification/dist/index.css";
import Vue from 'vue';
import router from '@app/router';
import App from '@app/App.vue';
import Server from '@app/util/Server';
import {applyTheme} from '@app/util/ThemeProvider';
import store from '@app/store/store';
import {VTooltip} from 'floating-vue'
import GlobalBrandLoaderCircle from '@/js/api/components/GlobalBrandLoaderCircle/index'
import Toast from "vue-toastification";
import VueCurrencyInput from 'vue-currency-input'
import Clipboard from 'v-clipboard';
import {isMobile} from 'mobile-device-detect';

import PrimeVue from 'primevue/config';
import Calendar from 'primevue/calendar/calendar.common';
import MultiSelect from 'primevue/multiselect/multiselect.common';
import DropdownFloating from '@app/components/_ui/DropdownFloating/Dropdown.vue'
import YoButton from "@app/components/_ui/YoButton.vue";
import YoCheckbox from "@app/components/_ui/YoCheckbox.vue";
import YoDate from "@app/components/_ui/YoDate.vue";
import YoInput from "@app/components/_ui/YoInput.vue";
import YoCurrencyInput from "@app/components/_ui/YoCurrencyInput.vue";
import PhoneInput from "@app/components/PhoneInput.vue";
import InnInput from "@app/components/InnInput.vue";
import OgrnInput from "@app/components/OgrnInput.vue";
import GenderSelect from "@app/components/GenderSelect.vue";
import VCalendar from 'v-calendar';

import moment from 'moment';
moment.locale('ru');
moment.updateLocale('ru', {
  week : {
    dow : 1
  }
})

Vue.use(PrimeVue, {
  locale: {
    clear: 'Очистить',
    apply: 'Применить',
    accept: 'Да',
    reject: 'Нет',
    choose: 'Выбрать',
    upload: 'Загрузить',
    cancel: 'Отмена',
    dayNames: ["Воскресенье", "Понедельник", "Вторник", "Среда", "Четверг", "Пятница", "Суббота"],
    dayNamesShort: ["Вс", "Пн", "Вт", "Ср", "Чт", "Пт", "Сб"],
    dayNamesMin: ["Вс", "Пн", "Вт", "Ср", "Чт", "Пт", "Сб"],
    monthNames: ["Январь", "Февраль", "Март", "Апрель", "Май", "Июнь", "Июль", "Август", "Сентябрь", "Октябрь", "Ноябрь", "Декабрь"],
    monthNamesShort: ["Янв", "Фев", "Март", "Апр", "Май", "Июнь", "Июль", "Авг", "Сент", "Окт", "Нояб", "Дек"],
    today: 'Сегодня',
    firstDayOfWeek: 1,
    dateFormat: 'dd-mm-yy',
  }
})

Vue.component('Calendar', Calendar);
Vue.component('MultiSelect', MultiSelect);

window.axios = axios
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'
axios.defaults.withCredentials = true

Vue.component('YoButton', YoButton);
Vue.component('YoDate', YoDate);
Vue.component('YoInput', YoInput);
Vue.component('InnInput', InnInput);
Vue.component('OgrnInput', OgrnInput);
Vue.component('PhoneInput', PhoneInput);
Vue.component('YoCheckbox', YoCheckbox);
Vue.component('YoCurrencyInput', YoCurrencyInput);
Vue.component('GenderSelect', GenderSelect);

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

Vue.use(Toast, options);
Vue.use(Clipboard)
Vue.use(VueCurrencyInput, pluginOptions)
Vue.use(VCalendar)

Vue.component('VDropdown', DropdownFloating)
Vue.directive('tooltip', VTooltip);
Vue.directive('click-outside', {
  bind: function (el, binding, vnode) {
    el.clickOutsideEvent = function (event) {
      if (!(el === event.target || el.contains(event.target))) {
        vnode.context[binding.expression](event);
      }
    };
    document.body.addEventListener('click', el.clickOutsideEvent)
  },
  unbind: function (el) {
    document.body.removeEventListener('click', el.clickOutsideEvent)
  },
});

Vue.prototype.$server = Server;
Vue.prototype.$loader = GlobalBrandLoaderCircle;
Vue.prototype.moment = moment;
Vue.prototype.$isMobile = isMobile;

new Vue({
  el: '#app',
  router,
  store,
  data() {
    return {
      prevPage: null,
    }
  },
  async created() {
    applyTheme();
    this.$store.commit('user/fillUser', window.user);
    this.$store.dispatch('user/loadNotifications');
    this.$store.dispatch('common/loadNonViewedTasks')
  },
  render: h => h(App),
});

