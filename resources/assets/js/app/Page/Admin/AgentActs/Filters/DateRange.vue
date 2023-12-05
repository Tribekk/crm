<template>
  <div class="date-range-wrapper">
    <yo-date-picker v-model="range.from" format="DD.MM.YYYY" placeholder="от"/>
    <span>-</span>
    <yo-date-picker v-model="range.to" format="DD.MM.YYYY" placeholder="до"/>
  </div>
</template>

<script>
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";

export default {
  name: "DateRange",
  components: {YoDatePicker},
  props: {
    range: {
      required: true,
      type: Object,
    },
  },
}
</script>
<style lang="scss" scoped>
.date-range-wrapper {
  display: flex;
  align-items: center;

  & > *:nth-child(n+2) {
    margin-left: 10px;
  }
}
</style>
