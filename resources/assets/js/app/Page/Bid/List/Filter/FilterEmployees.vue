<template>
  <v-dropdown>
    <div
      class="filter-button filter-tag"
      :class="{'_active-filter':value.curator || value.agentEntity || value.agentFio}"
    >
      Участники
      <i class="pi pi-angle-down ml-2" />
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <input
              v-model="value.curator"
              class="form-control mt-2"
              type="text"
              autocomplete="off"
              placeholder="ФИО куратора"
            >
          </div>
          <div class="form-group">
            <input
              v-model="value.agentEntity"
              class="form-control mt-2"
              type="text"
              autocomplete="off"
              placeholder="Наименование агентства"
            >
          </div>
          <div class="form-group">
            <input
              v-model="value.agentFio"
              class="form-control mt-2"
              type="text"
              autocomplete="off"
              placeholder="ФИО агента"
            >
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>
export default {
  name: "FilterEmployees",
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
