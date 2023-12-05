<template>
  <v-dropdown>
    <div
      class="filter-button filter-tag"
      :class="{'_active-filter':value.biddingDateStart || value.biddingDateEnd}"
    >
      Дата торгов/Подведение итогов
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <yo-date-picker
              v-model="value.biddingDateStart"
              :customClass="'mt-2'"
              format="DD.MM.YYYY"
              name="biddingDateStart"
              placeholder="от"
            />
          </div>
          <div class="form-group">
            <yo-date-picker
              v-model="value.biddingDateEnd"
              :customClass="'mt-2'"
              format="DD.MM.YYYY"
              name="biddingDateEnd"
              placeholder="до"
            />
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";

export default {
  name: "FilterBiddingDate",
  components: {YoDatePicker, SvgArrowDown},
  props: {
    value: {
      required: true,
      default: []
    }
  },
}
</script>

<style scoped>

</style>
