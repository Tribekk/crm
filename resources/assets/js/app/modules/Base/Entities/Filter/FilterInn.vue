<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':value.inn || value.name}"
      class="filter-button filter-tag"
    >
      ИНН
      <i class="pi pi-angle-down ml-2" />
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <input
              v-model="value.inn"
              class="_md_small _hide_arrow form-control"
              pattern="\d*"
              type="number"
              autocomplete="off"
              placeholder="ИНН"
            >
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>
export default {
  name: "FilterInn",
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
