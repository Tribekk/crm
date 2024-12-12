import axios from 'axios'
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
import {VTooltip} from 'floating-vue'
import GlobalBrandLoaderCircle from '@app/components/_ui/Loaders/GlobalBrandLoaderCircle/index'
import Toast from "vue-toastification";
import VueCurrencyInput from 'vue-currency-input'
import Clipboard from 'v-clipboard';
import {isMobile} from 'mobile-device-detect';

import PrimeVue from 'primevue/config';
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
import Calendar from 'primevue/calendar/calendar.common';
import MultiSelect from 'primevue/multiselect/multiselect.common';
Vue.component('Calendar', Calendar);
Vue.component('MultiSelect', MultiSelect);

import DropdownFloating from '@app/components/_ui/DropdownFloating/Dropdown.vue'
import YoButton from "@app/components/_ui/YoButton.vue";
import YoCheckbox from "@app/components/_ui/YoCheckbox.vue";
import YoDate from "@app/components/_ui/YoDate.vue";
import YoInput from "@app/components/_ui/YoInput.vue";
import YoCurrencyInput from "@app/components/_ui/YoCurrencyInput.vue";
import YoBankAccountNumber from "@app/components/_ui/Specific/YoBankAccountNumber.vue";
import YoPhone from "@app/components/_ui/Specific/YoPhone.vue";
import YoInn from "@app/components/_ui/Specific/YoInn.vue";
import YoBidTypes from "@app/components/_ui/Specific/YoBidTypes.vue";
import YoBankBik from "@app/components/_ui/Specific/YoBankBik.vue";
import YoYesNoSelect from "@app/components/_ui/Specific/YoYesNoSelect.vue";
import YoRegionSelect from "@app/components/_ui/Specific/YoRegionSelect.vue";
import YoDaData from "@app/components/_ui/Specific/YoDaData.vue";
import YoSupremeGoverningBodySelect from "@app/components/_ui/Specific/YoSupremeGoverningBodySelect.vue";
import YoTaxationSystemSelect from "@app/components/_ui/Specific/YoTaxationSystemSelect.vue";
import YoPledgeTypeSelect from "@app/components/_ui/Specific/YoPledgeTypeSelect.vue";
import YoEmployeesAmount from "@app/components/_ui/Specific/YoEmployeesAmount.vue";
import YoShareLargestBuyer from "@app/components/_ui/Specific/YoShareLargestBuyer.vue";
import YoTermWorkWithBank from "@app/components/_ui/Specific/YoTermWorkWithBank.vue";
import YoAccountingTypeSelect from "@app/components/_ui/Specific/YoAccountingTypeSelect.vue";
import YoYesNoRadio from "@app/components/_ui/Specific/YoYesNoRadio.vue";
import YoSnils from "@app/components/_ui/Specific/YoSnils.vue";
import YoGenderSelect from "@app/components/_ui/Specific/YoGenderSelect.vue";
import YoMaritalStatusSelect from "@app/components/_ui/Specific/YoMaritalStatusSelect.vue";
import YoShare from "@app/components/_ui/Specific/YoShare.vue";
import YoCountrySelect from "@app/components/_ui/Specific/YoCountrySelect.vue";
import YoDocumentType from "@app/components/_ui/Specific/YoDocumentType.vue";
import YoDocumentSeries from "@app/components/_ui/Specific/YoDocumentSeries.vue";
import YoDocumentNumber from "@app/components/_ui/Specific/YoDocumentNumber.vue";
import YoBasisOfAuthoritySelect from "@app/components/_ui/Specific/YoBasisOfAuthoritySelect.vue";
import YoDaDataFms from "@app/components/_ui/Specific/YoDaDataFms.vue";
import YoBalanceInput from "@app/components/_ui/Specific/YoBalanceInput.vue";
import VCalendar from 'v-calendar';

window.axios = axios
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'
axios.defaults.withCredentials = true

Vue.component('YoButton', YoButton);
Vue.component('YoDate', YoDate);
Vue.component('YoInput', YoInput);
Vue.component('YoBankBik', YoBankBik);
Vue.component('YoBidTypes', YoBidTypes);
Vue.component('YoInn', YoInn);
Vue.component('YoPhone', YoPhone);
Vue.component('YoBankAccountNumber', YoBankAccountNumber);
Vue.component('YoCheckbox', YoCheckbox);
Vue.component('YoCurrencyInput', YoCurrencyInput);
Vue.component('YoYesNoSelect', YoYesNoSelect);
Vue.component('YoRegionSelect', YoRegionSelect);
Vue.component('YoDaData', YoDaData);
Vue.component('YoSupremeGoverningBodySelect', YoSupremeGoverningBodySelect);
Vue.component('YoTaxationSystemSelect', YoTaxationSystemSelect);
Vue.component('YoPledgeTypeSelect', YoPledgeTypeSelect);
Vue.component('YoEmployeesAmount', YoEmployeesAmount);
Vue.component('YoShareLargestBuyer', YoShareLargestBuyer);
Vue.component('YoTermWorkWithBank', YoTermWorkWithBank);
Vue.component('YoAccountingTypeSelect', YoAccountingTypeSelect);
Vue.component('YoYesNoRadio', YoYesNoRadio);
Vue.component('YoSnils', YoSnils);
Vue.component('YoGenderSelect', YoGenderSelect);
Vue.component('YoMaritalStatusSelect', YoMaritalStatusSelect);
Vue.component('YoShare', YoShare);
Vue.component('YoCountrySelect', YoCountrySelect);
Vue.component('YoDocumentType', YoDocumentType);
Vue.component('YoDocumentSeries', YoDocumentSeries);
Vue.component('YoDocumentNumber', YoDocumentNumber);
Vue.component('YoBasisOfAuthoritySelect', YoBasisOfAuthoritySelect);
Vue.component('YoDaDataFms', YoDaDataFms);
Vue.component('YoBalanceInput', YoBalanceInput);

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

Vue.prototype.$support = Support;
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
    if (this.$store.getters['user/id']) {
      this.$store.dispatch('loadDirectories');
    }
    this.$store.dispatch('common/loadNonViewedTasks')
  },
  render: h => h(App),
});

