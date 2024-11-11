<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':value.principalInn || value.principalName}"
      class="filter-button filter-tag"
    >
      Клиент
      <i class="pi pi-angle-down ml-2" />
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <input
              v-model="value.principalInn"
              class="form-control mt-2"
              pattern="\d*"
              type="number"
              autocomplete="off"
              placeholder="ИНН"
            >
          </div>
          <div class="form-group">
            <input
              v-model="value.principalName"
              class="form-control mt-2"
              type="text"
              autocomplete="off"
              placeholder="Наименование"
            >
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>

export default {
  name: "FilterPrincipal",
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
