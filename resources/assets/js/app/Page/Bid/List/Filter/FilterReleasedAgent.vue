<template>
  <v-dropdown>
    <div class="filter-button filter-tag">
      Последняя выдача
      <i class="pi pi-angle-down ml-2" />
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
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
export default {
  name: "FilterReleasedAgent",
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
