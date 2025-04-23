import Vue from 'vue';
import router from './router.js'
import App from './App.vue'
import GlobalBrandLoaderCircle from '@/js/api/components/GlobalBrandLoaderCircle/index'
import {VTooltip} from "floating-vue";
import 'floating-vue/dist/style.css'
import PrimeVue from 'primevue/config';
import Calendar from 'primevue/calendar/calendar.common';
import store from '@analytics/store/store';

Vue.directive('tooltip', VTooltip);
Vue.prototype.$loader = GlobalBrandLoaderCircle;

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

new Vue({
  el: '#app',
  router,
  store,
  async created() {
    this.$store.commit('user/fillUser', window.user)
  },
  render: h => h(App)
});
