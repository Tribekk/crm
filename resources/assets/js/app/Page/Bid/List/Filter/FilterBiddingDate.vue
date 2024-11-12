<template>
  <v-dropdown>
    <div
      class="filter-button filter-tag"
      :class="{'_active-filter':value.biddingDateStart || value.biddingDateEnd}"
    >
      Дата торгов/Подведение итогов
      <i class="pi pi-angle-down ml-2" />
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

export default {
  name: "FilterBiddingDate",
  components: {YoDatePicker},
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
