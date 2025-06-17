<template>
  <div class="flex flex-wrap gap-1 items-start sm:flex-nowrap relative z-10">
    <!-- Кнопки периодов -->
    <button
      v-for="period in periodsOptions"
      v-if="period.id !== periodsEnum.CUSTOM.id || type !== periodsEnum.CUSTOM.id"
      :key="period.id"
      :disabled="disabled"
      @click="selectPeriod(period)"
      :class="[
        'btn-nude',
        period.id === type ? 'btn-nude-active' : ''
      ]"
    >
      {{ period.title }}
    </button>

    <!-- Кастомный календарь -->
    <span v-show="type === periodsEnum.CUSTOM.id" class="w-full sm:w-auto">
      <Calendar
        ref="calendar"
        v-model="date"
        :dateFormat="format"
        class="p-calendar-w-btn w-full sm:w-auto"
        inputClass="calendar-input"
        selectionMode="range"
        :disabled="disabled"
        @date-select="changeDates"
        :placeholder="finalPlaceholder"
        appendTo="body"
        :autoZIndex="true"
        :baseZIndex="2000"
      />
    </span>
  </div>
</template>

<script>
import { props as propsMixin, slot as slotMixin } from '@app/components/_ui/mixins/common';
import { PeriodsEnum } from "@/js/api/Enums/EnumList";
import moment from "moment";

export default {
  name: "DateAwesomeRange",
  mixins: [slotMixin, propsMixin],
  props: {
    value: { required: true },
    format: { default: 'dd.mm.yy' },
    disabled: { default: false },
  },
  data() {
    return {
      from: moment().subtract(1, 'day').format('YYYY-MM-DD'),
      to: moment().format('YYYY-MM-DD'),
      type: PeriodsEnum.TODAY.id,
      periodsEnum: PeriodsEnum,
      periodsOptions: Object.values(PeriodsEnum),
      date: null,
    };
  },
  computed: {
    finalPlaceholder() {
      return this.$attrs.placeholder || 'Введите дату';
    },
  },
  created() {
    this.init();
  },
  methods: {
    changeDates() {
      if (!this.date?.[0] || !this.date?.[1]) return;
      this.from = moment(this.date[0]).format('YYYY-MM-DD');
      this.to = moment(this.date[1]).format('YYYY-MM-DD');
      this.emit();
    },
    selectPeriod(period) {
      this.type = period.id;

      if (this.type === PeriodsEnum.CUSTOM.id) {
        this.$nextTick(() => {
          this.$refs.calendar.overlayVisible = true;
        });
        return;
      }

      this.emit();
    },
    init() {
      if (!this.value) return;
      if (!this.value.type && (!this.value.from || !this.value.to)) return;

      this.type = this.value.type || PeriodsEnum.CUSTOM.id;
      this.from = this.value.from;
      this.to = this.value.to;

      if (this.type === PeriodsEnum.CUSTOM.id) {
        this.date = [new Date(this.from), new Date(this.to)];
      }
    },
    emit() {
      this.$emit('input', {
        from: this.from,
        to: this.to,
        type: this.type,
      });
    },
  },
  watch: {
    value() {
      this.init();
    },
  },
};
</script>

<style scoped>
/* Кастомная кнопка нюдового стиля */
.btn-nude {
  padding: 0.25rem 0.75rem;
  height: 36px;
  border-radius: 8px;
  font-size: 0.875rem;
  font-weight: 600;
  color: #4a4a4a;
  background-color: #fdfdfd;
  border: 1px solid #d4d4d4;
  transition: all 0.2s ease;
  cursor: pointer;
}

.btn-nude:hover {
  background-color: #f3f3f3;
}

.btn-nude-active {
  background-color: #dff3e3;
  color: #1a1a1a;
  border-color: #bfe3cd;
}

/* Инпут календаря */
.calendar-input {
  padding: 0.25rem 0.75rem;
  height: 36px;
  border-radius: 8px;
  font-size: 0.875rem;
  font-weight: 500;
  border: 1px solid #ccc;
  outline: none;
  width: 100%;
}

.calendar-input:focus {
  border-color: #4caf50;
  box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
}
</style>
