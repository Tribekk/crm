<template>
  <div>
    <label v-if="label" :for="id">{{ label }}</label>
    <v-date-picker
      v-model="propModel"
      :minute-increment="5"
      :disabled-dates="disabledDates"
      :masks="{ L :format }"
      :timezone="timezone"
      mode="dateTime"
      is24hr
      ref="calendar"
    >
      <template v-slot="{ inputValue, togglePopover }">
        <div class="calendar-selector">
          <svg-calendar height="18px" class="calendar-icon"/>
          <template v-if="inputValue">
            <input
              @click="togglePopover"
              :value="inputValue"
              :id="id"
              class="form-control"
              type="text"
            />
            <span @click="clearDate()" class="date-clear">
              <svg-x v-if="clear"/>
            </span>
          </template>
          <template v-else>
            <input
              @click="togglePopover"
              :placeholder="placeholder"
              :id="id"
              class="form-control"
              type="text"
            />
            <span @click="clearDate()" class="date-clear">
              <svg-x v-if="clear"/>
            </span>
          </template>
        </div>
      </template>
    </v-date-picker>
  </div>
</template>

<script>
import SvgCalendar from "@app/components/svg/SvgCalendar.vue";
import {subDays} from "date-fns";
import SvgX from "@app/components/svg/SvgX.vue";

export default {
  name: "DateTime",
  components: {SvgX, SvgCalendar},
  props: {
    value: {
      type: String | Date,
      default: '',
    },
    placeholder: {
      type: String,
      default: 'Дата',
    },
    clear: {
      type: Boolean,
      default: true,
    },
    format: {
      type: String,
      default: 'DD.MM.YYYY',
    },
    timezone: {
      type: String,
      default: 'Europe/Moscow',
    },
    label: {
      required: false,
      type: String,
    }
  },
  computed: {
    id() {
      return `date-time-${this._uid}`
    },
    propModel: {
      get() {
        return this.value
      },
      set(value) {
        this.$emit('input', value)
      },
    },
  },
  data() {
    return {
      date: new Date(),
      disabledDates: null
    };
  },
  created() {
    this.disabledDates = [{start: null, end: subDays(new Date(), 1)}]
  },
  methods: {
    clearDate() {
      this.$emit('input', null)
    }
  }
}
</script>

<style scoped lang="scss">
.calendar-selector {
  position: relative;
  border-radius: 8px;
  display: flex;
  align-items: center;
  gap: 5px;
  cursor: pointer;
  font-weight: inherit;
  color: inherit;

  input {
    padding: 0.5rem 2.2rem;
  }
}

.calendar-icon {
  position: absolute;
  left: 12px;
  color: rgb(var(--color-gray-400));
}

.date-clear {
  position: absolute;
  right: 12px;
  top: 18px;
  color: rgb(var(--color-gray-400));

  svg {
    width: 20px;
    height: 20px;
  }
}
</style>
