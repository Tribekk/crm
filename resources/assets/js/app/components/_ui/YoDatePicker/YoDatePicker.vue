<template>
  <div class="datepicker">
    <div @click="activateDatePicker" class="datepicker_field" id="datepickerInput">
      <svg-calendar class="datepicker_icon"/>
      <input
        v-mask="['##.##.####']"
        v-model="displayValue"
        @input="inputDate"
        @change="changeInputPicker"
        @keydown.enter.prevent="show = false"
        @keydown.tab="show = false"
        @focus="() => $emit('focus')"
        @blur="blur"
        type="text"
        :id="id"
        :name="name"
        :readonly="!editable || readonly"
        :disabled="disabled"
        :placeholder="placeholder"
        :class="customClass"
        class="datepicker__input form-control"
        autocomplete="off"
      />
      <button
        v-show="displayValue && !disabled"
        @click="clearDate"
        type="button"
        class="clear"
        title="Очистить дату"
      >
        <span aria-hidden="true">&times;</span>
      </button>
    </div>

    <div class="datepicker-panel" :class="{hidden:!show}" :style="elementPosition" id="datepickerPanel">
      <div class="datepicker-panel__header">
        <div @click="monthClick(-1)" class="pagination-btn">
          <svg-arrow-left/>
        </div>
        <div class="flex">
          <multi-select
            v-model="activeMonth"
            @input="setMonth"
            :options="months"
            :searchable="false"
            :show-labels="false"
            placeholder="Месяц"
            label="label"
            track-by="code"
            class="datepicker-month-select border-r-0 rounded-r-none w-auto"
          />
          <multi-select
            v-model="activeYear"
            @input="setYear"
            :options="years"
            :searchable="false"
            :show-labels="false"
            placeholder="Год"
            class="datepicker-year-select rounded-l-none"
          />
        </div>

        <div @click="monthClick(1)" class="pagination-btn">
          <svg-arrow-right/>
        </div>
        <button
          @click="show = false"
          type="button"
          class="close-button"
          title="Закрыть"
        >
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="datepicker-panel__content">
        <table>
          <thead>
          <tr class="date-days">
            <th v-for="day in days" :key="'day'+day">{{ day }}</th>
          </tr>
          </thead>
          <tbody>
          <tr v-for="week in 6" :key="'week'+week">
            <td
              v-for="j in 7"
              :key="'weekRow'+j"
              @click="
                  !lessThanMinDate(date[defineDayIndex(week, j)] && date[defineDayIndex(week, j)].time) &&
                  !moreThanMinDate(date[defineDayIndex(week, j)] && date[defineDayIndex(week, j)].time)
                    ? pickDate(defineDayIndex(week, j))
                    : showAlert()
                "
              :class="[
                  date[defineDayIndex(week, j)] && date[defineDayIndex(week, j)].status,
                  lessThanMinDate(date[defineDayIndex(week, j)] && date[defineDayIndex(week, j)].time) ||
                  moreThanMinDate(date[defineDayIndex(week, j)] && date[defineDayIndex(week, j)].time)
                    ? 'disabled'
                    : '',
                ]"
              :date="date[defineDayIndex(week, j)] && date[defineDayIndex(week, j)].date"
            >{{ date[defineDayIndex(week, j)] && date[defineDayIndex(week, j)].text }}
            </td>
          </tr>
          </tbody>
        </table>
        <transition name="alert">
          <div v-if="alert" class="datepicker-alert">Дата вне диапазона!</div>
        </transition>
      </div>
    </div>
  </div>
</template>

<script>
import _ from "lodash";
import { mask } from 'vue-the-mask'
import SvgCalendar from "@app/components/svg/SvgCalendar.vue";
import SvgArrowLeft from "@app/components/svg/SvgArrowLeft.vue";
import SvgArrowRight from "@app/components/svg/SvgArrowRight.vue";
import { isMobile } from "mobile-device-detect";
import MultiSelect from 'vue-multiselect';

export default {
  components: {SvgArrowRight, SvgArrowLeft, SvgCalendar, MultiSelect},
  directives: {mask},
  props: {
    readonly: {
      type: Boolean,
      default: false,
    },
    editable: {
      type: Boolean,
      default: true,
    },
    disabled: {
      type: Boolean,
      default: false,
    },
    value: {
      // eslint-disable-next-line
      type: String | Date,
      default: '',
    },
    /**
     * Минимально возможная дата
     */
    minDate: {
      // eslint-disable-next-line
      type: String | Date,
      default: '',
    },

    /**
     * Максимально возможная дата
     */
    maxDate: {
      // eslint-disable-next-line
      type: String | Date,
      default: '',
    },
    customClass: {
      // eslint-disable-next-line
      type: String | Object | Array,
      default: 'form-control',
    },
    placeholder: {
      type: String,
      default: 'Выберите дату',
    },

    /**
     * Формат даты
     */
    format: {
      type: String,
      default: 'YYYY-MM-DD',
    },

    /**
     * Формат хранимого значения
     */
    valueFormat: {
      type: String,
      default: 'YYYY-MM-DD',
    },
    /**
     * HTML аттрибут для input поля
     */
    id: {
      required: false,
    },
    name: {
      type: String,
      default: '',
    },
    /**
     * Допустимая дата для выбора, отосительно текущей
     *
     * При 2 указание 5 дней, для выбора будут доступны даты -5 дней от текущей и +5 в другую сторону
     */
    range: {
      type: Number,
      default: null,
    },
    // событие на click
    onClick: {
      type: Function,
    },
  },
  data() {
    return {
      show: false,
      days: ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'],
      months: [ { label:'Январь', code: 0 }, { label:'Февраль', code: 1 }, { label:'Март', code: 2 }, { label:'Апрель', code: 3 }, { label:'Май', code: 4 }, { label:'Июнь', code: 5 }, { label:'Июль', code: 6 }, { label:'Август', code: 7 }, { label:'Сентябрь', code: 8 }, { label:'Октябрь', code: 9 }, { label:'Ноябрь', code: 10 }, { label:'Декабрь', code: 11 } ],
      years: [],
      date: [],
      currentDate: '',
      activeMonth: {label: 'Январь', code: 0},
      activeYear: null,
      picker: '',
      dateYear: '',
      displayValue: '',
      alert: false,
      startDate: '',
      elementPosition: {},
    };
  },
  watch: {
    value() {
      if (this.value !== null && this.value !== '') {
        this.currentDate = this.parse(this.value);
        this.picker = this.parse(this.value);
        this.displayValue = this.stringify(this.parse(this.value));
      } else {
        this.displayValue = '';
      }
    },
    picker() {
      this.update();
    },
    show() {
      if (this.readonly || this.disabled) {
        this.show = false;
        return;
      }
      this.picker = new Date(this.currentDate);
      this.update();
    },
    displayValue(newValue) {
      const dateArray = newValue.split('.');
      const newDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
      this.picker = this.isValidDate(newDate) ? newDate : new Date();
      this.currentDate = this.isValidDate(newDate) ? newDate : new Date();
    },
  },
  created() {
    if (this.value !== null && this.value !== '') {
      this.currentDate = this.parse(this.value);
      this.picker = this.parse(this.value);
      this.displayValue = this.stringify(this.parse(this.value));
    } else {
      this.currentDate = new Date();
      this.picker = new Date();
      this.displayValue = '';
    }
    this.activeMonth = { label: this.months[this.picker.getMonth()].label, code: this.picker.getMonth() };
    this.activeYear = this.picker.getFullYear();

    this.generateYears();
    this.startDate = this.currentDate;
    document.addEventListener('click', this.leave, false);
  },
  beforeDestroy() {
    document.removeEventListener('click', this.leave, false);
  },
  methods: {
    activateDatePicker() {
      this.show = !this.show
      if (!isMobile) {
        this.checkElementPosition()
      }
      this.$emit('onClick');
    },

    isValidDate(d) {
      return d instanceof Date && !isNaN(d);
    },
    /**
     * Изменение даты
     */
    changeInputPicker() {
      if (this.currentDate !== '') {
        this.displayValue = this.stringify();
      }
      this.$emit('change', this.stringify(this.currentDate, this.valueFormat));
    },

    inputDate() {
      if (this.currentDate !== '') {
        try {
          const date = new Date(this.currentDate);
          this.activeYear = date.getFullYear();
          this.activeMonth = {label: this.months[date.getMonth()].label, code: date.getMonth()};
          this.setYear();
          this.setMonth();
        } catch (e) {
          console.error('Ошибка определения даты из this.currentDate', e);
        }
      }
    },

    /**
     * Определения индекса даты
     * @param week Неделя
     * @param day День недели
     * @return number
     */
    defineDayIndex(week, day) {
      return (week - 1) * 7 + day;
    },
    /**
     * Формирование календаря на месяц
     */
    update() {
      const arr = [];
      const now = new Date();
      const time = new Date(this.picker) || new Date();
      time.setMonth(time.getMonth(), 1); // the first day
      let curFirstDay = time.getDay();
      curFirstDay === 0 && (curFirstDay = 7);
      time.setDate(0); // the last day
      const lastDayCount = time.getDate();
      for (let i = curFirstDay; i > 0; i--) {
        arr.push({
          text: lastDayCount - i + 1,
          time: new Date(time.getFullYear(), time.getMonth(), lastDayCount - i + 1),
          status: 'date-pass',
        });
      }
      time.setMonth(time.getMonth() + 2, 0); // the last day of this month
      const curDayCount = time.getDate();
      time.setDate(1); // fix bug when month change
      const value = this.value || this.stringify(new Date());
      for (let i = 0; i < curDayCount; i++) {
        const tmpTime = new Date(time.getFullYear(), time.getMonth(), i + 1);
        let status = '';
        this.stringify(tmpTime) === this.stringify(now) && (status = 'date-now');
        this.stringify(tmpTime, this.valueFormat) === value && (status = 'date-active');
        tmpTime === now && (status = 'date-now');
        arr.push({
          text: i + 1,
          time: tmpTime,
          status,
        });
      }
      let j = 1;
      while (arr.length < 42) {
        arr.push({
          text: j,
          time: new Date(time.getFullYear(), time.getMonth() + 1, j),
          status: 'date-future',
        });
        j++;
      }
      this.date = arr;
    },
    generateYears() {
      if (this.maxDate) {
        this.years = _.range(new Date(this.maxDate).getFullYear(), this.activeYear - 80);
      } else {
        this.years = _.range(new Date().getFullYear() + 10, this.activeYear - 80);
      }
    },

    updateActiveSelect() {
      this.activeMonth = { label: this.months[this.picker.getMonth()].label, code: this.picker.getMonth() };
      this.activeYear = this.picker.getFullYear();
      this.generateYears();
    },

    /**
     * Смена года
     */
    yearClick(flag) {
      this.picker.setFullYear(this.picker.getFullYear() + flag);
      this.picker = new Date(this.picker);
      this.updateActiveSelect();
    },

    /**
     * Смена месяца
     */
    monthClick(flag) {
      this.picker.setMonth(this.picker.getMonth() + flag);
      this.picker = new Date(this.picker);
      this.updateActiveSelect();
    },

    /**
     * Смена месяца
     */
    setMonth() {
      this.picker.setMonth(this.activeMonth.code);
      this.picker = new Date(this.picker);
    },

    /**
     * Смена года
     */
    setYear() {
      this.picker.setYear(this.activeYear);
      this.picker = new Date(this.picker);
      this.generateYears();
    },

    /**
     * Выбор даты
     */
    pickDate(index) {
      this.show = false;
      this.currentDate = new Date(this.date[index].time);
      this.picker = new Date(this.date[index].time);
      this.displayValue = this.stringify();
      this.$emit('input', this.stringify(this.currentDate, this.valueFormat));

      this.$emit('change', this.stringify(this.currentDate, this.valueFormat));
    },

    /**
     * Получение даты
     * @param str
     */
    parse(str) {
      const time = new Date(str);
      return isNaN(time.getTime()) ? null : time;
    },

    /**
     * Приведение даты в нужному формату
     * @param time
     * @param format
     * @return {string|void | string}
     */
    stringify(time = this.currentDate, format = this.format) {
      if (typeof time !== 'object') return '';
      const year = time.getFullYear();
      const month = time.getMonth() + 1;
      const date = time.getDate();
      const monthName = this.months[time.getMonth()].label;
      const map = {
        YYYY: year,
        MMM: monthName,
        MM: `0${ month }`.slice(-2),
        M: month,
        DD: `0${ date }`.slice(-2),
        D: date,
      };
      return format.replace(/Y+|M+|D+/g, str => map[str]);
    },
    leave(e) {
      if (!this.$el.contains(e.target)) {
        this.show = false;
      }
    },
    blur() {
      if (this.displayValue !== '') {
        this.$emit('input', this.isValidDate(this.currentDate) ? this.stringify(this.currentDate, this.valueFormat) : '');
      }
      this.$emit('blur');
    },
    lessThanMinDate(date) {
      if (this.minDate) {
        return new Date(date).getTime() < new Date(this.minDate).getTime();
      }
      if (this.range) {
        const now = new Date(this.startDate);
        return new Date(date).getTime() < now.setDate(now.getDate() - this.range - 1);
      }
      return false;
    },
    moreThanMinDate(date) {
      if (this.maxDate) {
        return new Date(date).getTime() > new Date(this.maxDate).getTime();
      }
      if (this.range) {
        const now = new Date(this.startDate);
        return new Date(date).getTime() > now.setDate(now.getDate() + this.range);
      }
      return false;
    },
    showAlert() {
      this.alert = true;
      setTimeout(() => {
        this.alert = false;
      }, 1500);
    },
    clearDate() {
      this.currentDate = new Date();
      this.picker = new Date();
      this.displayValue = '';
      this.$emit('change', this.displayValue);
      this.$emit('input', this.displayValue);
    },
    checkElementPosition() {
      let datepickerInput = document.getElementById('datepickerInput');

      if (datepickerInput.getBoundingClientRect().top + 300 < document.documentElement.clientHeight) {
        if (datepickerInput.getBoundingClientRect().left + 250 < document.documentElement.clientWidth) {
          this.elementPosition = {top: datepickerInput.offsetHeight + 10 + 'px', left: '0px'}
        } else {
          this.elementPosition = {top: datepickerInput.offsetHeight + 10 + 'px', right: '0px'}
        }
      } else {
        if (datepickerInput.getBoundingClientRect().left + 250 < document.documentElement.clientWidth) {
          this.elementPosition = {bottom: datepickerInput.offsetHeight + 10 + 'px', left: '0px'}
        } else {
          this.elementPosition = {bottom: datepickerInput.offsetHeight + 10 + 'px', right: '0px'}
        }

      }

    }
  },
};
</script>

<style scoped lang="scss">
@import "style";
</style>
