<template>
  <div class="yo-control yo-date flex items-end items-center">
    <button
      v-for="period in periodsOptions"
      v-if="period.id !== periodsEnum.CUSTOM.id || type !== periodsEnum.CUSTOM.id"
      :key="period.id"
      class="btn ml-1 btn-sm"
      :class="{ 'btn-primary': period.id === type, 'btn-outline-secondary': period.id !== type}"
      :disabled="disabled"
      @click="selectPeriod(period)"
    >
      {{ period.title }}
    </button>
    <span v-show="type === periodsEnum.CUSTOM.id" class="ml-1">
      <Calendar
        ref="calendar"
        v-model="date"
        selectionMode="range"
        :dateFormat="format"
        @date-select="changeDates"
        inputClass="form-control form-control-sm"
        class="p-calendar-w-btn"
      />
    </span>
  </div>
</template>

<script>
import {props as propsMixin, slot as slotMixin} from '@app/components/_ui/mixins/common';
import {PeriodsEnum} from "@/js/api/Enums/EnumList";
import moment from "moment";

export default {
  name: "DateAwesomeRange",
  mixins: [slotMixin, propsMixin],
  props: {
    value: {
      required: true
    },
    format: {
      required: false,
      default: 'dd.mm.yy',
    },
    disabled: {
      required: false,
      default: false,
    },
  },
  computed: {
    finalPlaceholder() {
      if (this.$attrs.placeholder) {
        return this.$attrs.placeholder;
      }
      return 'Введите дату';
    }
  },
  data() {
    return {
      from: moment(new Date()).add(-1, 'd').format('YYYY-MM-DD'),
      to: moment(new Date()).format('YYYY-MM-DD'),
      type: PeriodsEnum.TODAY.id,
      periodsEnum: PeriodsEnum,
      periodsOptions: Object.values(PeriodsEnum),
      date: null,
    }
  },
  created() {
    this.init();
  },
  methods: {
    changeDates() {
      if (!this.date[0] || !this.date[1]) {
        return
      }
      this.from = moment(this.date[0]).format('YYYY-MM-DD');
      this.to = moment(this.date[1]).format('YYYY-MM-DD');
      this.emit();
    },
    selectPeriod(period) {
      this.type = period.id;
      if (this.type === PeriodsEnum.CUSTOM.id) {
        return;
      }
      this.emit();
    },
    init() {
      if (!this.value) {
        return;
      }
      if (!this.value.type && (!this.value.from || !this.value.to)) {
        return;
      }
      if (!this.value.type) {
        this.type = PeriodsEnum.CUSTOM.id;
        this.from = this.value.from;
        this.to = this.value.to;
        return;
      }
      this.type = this.value.type;
      this.from = this.value.from;
      this.to = this.value.to;
      if (this.type === PeriodsEnum.CUSTOM.id) {
        this.date = [
          new Date(this.from),
          new Date(this.to)
        ];
      }
    },
    emit() {
      this.$emit('input', {from: this.from, to: this.to, type: this.type});
    },
  },
  watch: {
    value() {
      this.init();
    },
  }
}
</script>
