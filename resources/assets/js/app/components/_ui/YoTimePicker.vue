<template>
  <div class="yo-control yo-time-picker">
    <slot>
      <label v-if="label" :for="fieldId" v-html="label"></label>
    </slot>
    <select
      v-model="model"
      v-tooltip="tooltip"
      @change="change"
      :id="fieldId"
      :class="[selectClass, this.hasErrors ? '_error' : '', 'form-control']"
    >
      <option
        v-if="!value"
        :value="null"
        disabled
      >
        {{ placeholder }}
      </option>
      <option
        v-for="item in timeList"
        :value="item"
        :key="item"
        :selected="item === model"
        :disabled="disabled"
      >
        {{ item }}
      </option>
    </select>
  </div>
</template>

<script>

import {slot as slotMixin, props as propsMixin} from '@app/components/_ui/mixins/common'
import _, {range} from 'lodash';

export default {
  name: "YoTimePicker",

  mixins: [slotMixin, propsMixin],

  props: {
    value: {
      required: true,
    },
    startHour: {
      required: true,
      type: Number,
    },
    endHour: {
      required: true,
      type: Number,
    },
    stepMinutes: {
      type: Number,
      default: 10,
    },
    placeholder: {
      required: false,
      default: 'Выберите значение',
    },
    selectClass: {
      required: false,
      default: '',
    }
  },

  computed: {
    timeList() {
      const result = [];
      const minutes = range(0, 60, this.stepMinutes)
      const hours = range(this.startHour, this.endHour)
      hours.forEach(hour => {
        minutes.forEach(minute => {
          const minuteStr = minute === 0 ? "00" : minute.toString()
          const hourStr = hour === 0 ? "00" : hour.toString()
          result.push(`${hourStr}:${minuteStr}`)
        })
      })
      result.push(`${this.endHour}:00`)
      return result
    },

    model: {
      get() {
        if (_.isNil(this.value)) {
          return null;
        }
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
      },
    }
  },

  methods: {
    change(value) {
      this.$emit('change', value);
    }
  }
}
</script>
