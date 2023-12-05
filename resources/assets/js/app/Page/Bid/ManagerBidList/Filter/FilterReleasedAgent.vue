<template>
  <v-dropdown>
    <div class="filter-button filter-tag">
      Последняя выдача
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <yo-date-picker
              v-model="value.releasedAgentDateStart"
              :customClass="'mt-2'"
              format="DD.MM.YYYY"
              name="releasedAgentDateStart"
              placeholder="от"
            />
          </div>
          <div class="form-group">
            <yo-date-picker
              v-model="value.releasedAgentDateEnd"
              :customClass="'mt-2'"
              format="DD.MM.YYYY"
              name="releasedAgentDateEnd"
              placeholder="до"
            />
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>

import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";

export default {
  name: "FilterReleasedAgent",
  components: {YoDatePicker, SvgArrowDown,},
  props: {
    value: {
      required: true,
      default: []
    }
  },
}
</script>

<style lang="scss" scoped>

</style>
