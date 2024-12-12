<template>
  <div>
    <new-date-picker
      v-model="propModel"
      is-range
      ref="calendar"
      mode="date"
    >
      <template v-slot="{ inputValue, togglePopover }">
        <div
          class="calendar-selector flex items-stretch nowrap"
          @click="togglePopover"
        >
          <svg-calendar height="14px" />
          <template v-if="inputValue.start && inputValue.end">
            <label>{{ inputValue.start }} - {{ inputValue.end }}</label>
            <span @click="clearDate()" class="date-clear">
              <svg-x v-if="clear"/>
            </span>
          </template>
          <template v-else>
            <label>{{ placeholder }}</label>
          </template>
        </div>
      </template>
    </new-date-picker>
  </div>
</template>

<script>

import SvgX from "@app/components/svg/SvgX.vue";
import SvgCalendar from "@app/components/svg/SvgCalendar.vue";

export default {
  name: "DateInlineRange",
  components: {SvgCalendar, SvgX},
  props: {
    value: {
      // eslint-disable-next-line
      type: String | Date,
      default: '',
    },
    placeholder: {
      type: String,
      default: 'Без срока',
    },
    clear: {
      type: Boolean,
      default: true,
    },
  },
  computed: {
    propModel: {
      get() {
        return this.value
      },
      set(value) {
        this.$emit('input', value)
        this.$refs.calendar.togglePopover()
      },
    },
  },
  methods: {
    clearDate() {
      this.value = null
    }
  }
}
</script>

<style scoped lang="scss">
.calendar-selector {
  gap: 5px;
  cursor: pointer;
  font-weight: inherit;
  color: inherit;
}

.date-clear {
  width: 16px;
  height: 16px;

  svg {
    width: 16px;
    height: 16px;
  }
}
</style>
