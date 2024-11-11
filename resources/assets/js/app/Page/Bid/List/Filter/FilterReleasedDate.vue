<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':value.dateReleasedStart || value.dateReleasedEnd}"
      class="filter-button filter-tag"
    >
      Дата выдачи
      <i class="pi pi-angle-down ml-2" />
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <yo-date-picker
              v-model="value.dateReleasedStart"
              :customClass="'mt-2'"
              format="DD.MM.YYYY"
              name="dateFinish"
              placeholder="от"
            />
          </div>
          <div class="form-group">
            <yo-date-picker
              v-model="value.dateReleasedEnd"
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
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
export default {
  name: "FilterReleasedDate",
  components: {YoDatePicker},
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
