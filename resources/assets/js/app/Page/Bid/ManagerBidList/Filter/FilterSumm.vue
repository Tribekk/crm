<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':value.sumFrom || value.sumTo}"
      class="filter-button filter-tag"
    >
      Сумма
      <i class="pi pi-angle-down ml-2" />
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <input
              v-model="value.sumFrom"
              class="form-control mt-2"
              type="number"
              autocomplete="off"
              placeholder="Сумма от"
            >
          </div>
          <div class="form-group">
            <input
              v-model="value.sumTo"
              class="form-control mt-2"
              type="number"
              autocomplete="off"
              placeholder="Сумма до"
            >
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>
export default {
  name: "FilterSumm",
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
