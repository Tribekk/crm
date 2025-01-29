<template>
  <yo-date-picker
    v-if="!isMobile"
    v-model="currentDate"
    :customClass="customClass"
    :disabled="disabled"
    :editable="editable"
    :format="format"
    :maxDate="maxDate"
    :minDate="minDate"
    :name="name"
    :placeholder="placeholder"
    :range="range"
    :readonly="readonly"
    @blur="() => $emit('blur')"
    @focus="() => $emit('focus')"
  />
  <input
    v-else
    v-model="currentDate"
    :class="customClass"
    :disabled="disabled"
    :max="maxDate"
    :min="minDate"
    :name="name"
    :placeholder="placeholder"
    :readonly="!editable || readonly"
    class="form-control"
    type="date"
    @blur="() => $emit('blur')"
    @focus="() => $emit('focus')"
  >
</template>

<script>
import {isMobile} from 'mobile-device-detect';
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";

export default {
  components: {YoDatePicker},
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
      type: String | Date,
      default: '',
    },
    /**
     * Минимально возможная дата
     */
    minDate: {
      type: String | Date,
      default: '',
    },

    /**
     * Максимально возможная дата
     */
    maxDate: {
      type: String | Date,
      default: '',
    },
    customClass: {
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

    name: {
      type: String,
      default: '',
    },
    /**
     * Допустимая дата для выбора, относительно текущей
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
      currentDate: '',
    };
  },
  created() {
    if (this.value !== null && this.value !== '') {
      this.currentDate = this.value
    }
  },
  methods: {
    change(val) {
      this.currentDate = val;
      this.$emit('change', val)
    }
  },
  computed: {
    isMobile() {
      return isMobile;
    },
  },
  watch: {
    value() {
      if (this.value !== null && this.value !== '') {
        this.currentDate = this.value
      } else {
        this.currentDate = null;
      }
    },
    currentDate() {
      this.$emit('input', this.currentDate)
      this.$emit('change', this.currentDate)
    },
  }
};
</script>

<style lang="scss" scoped>
@import "style";
</style>
