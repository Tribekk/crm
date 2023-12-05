<template>
  <v-dropdown>
    <div
      class="filter-button filter-tag"
      :class="{'_active-filter':value.dateNextTouchStart || value.dateNextTouchEnd}"
    >
      ДСК
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <yo-date-picker
              v-model="value.dateNextTouchStart"
              :customClass="'mt-2'"
              format="DD.MM.YYYY"
              name="dateNextTouchStart"
              placeholder="от"
            />
          </div>
          <div class="form-group">
            <yo-date-picker
              v-model="value.dateNextTouchEnd"
              :customClass="'mt-2'"
              format="DD.MM.YYYY"
              name="dateNextTouchEnd"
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
  name: "FilterDateNextTouch",
  components: {YoDatePicker, SvgArrowDown,},
  props: {
    value: {
      required: true,
      default: []
    }
  },
}
</script>
