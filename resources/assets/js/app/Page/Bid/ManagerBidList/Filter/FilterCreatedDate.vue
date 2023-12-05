<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':value.dateCreatedStart || value.dateCreatedEnd}"
      class="filter-button filter-tag"
    >
      Дата создания
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <yo-date-picker
              v-model="value.dateCreatedStart"
              :customClass="'mt-2'"
              format="DD.MM.YYYY"
              name="dateFinish"
              placeholder="от"
            />
          </div>
          <div class="form-group">
            <yo-date-picker
              v-model="value.dateCreatedEnd"
              :customClass="'mt-2'"
              format="DD.MM.YYYY"
              name="dateFinish"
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
  name: "FilterCreatedDate",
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
