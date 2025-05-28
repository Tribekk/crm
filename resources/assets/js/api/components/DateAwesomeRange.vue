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
        baseBtnClass,
        period.id === type ? activeBtnClass : inactiveBtnClass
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
        inputClass="px-3 py-1 h-8 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring focus:border-primary"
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
      baseBtnClass:
        'px-3 py-1 rounded-lg text-sm font-medium transition cursor-pointer border backdrop-blur h-[36px]',
      activeBtnClass:
        'bg-green-100 text-black border-green-300 hover:bg-green-200',
      inactiveBtnClass:
        'bg-white/30 text-gray-700 border-gray-300 hover:bg-white/50',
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
          this.$refs.calendar.overlayVisible = true; // вручную открываем календарь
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
