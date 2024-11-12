<template>
  <v-dropdown>
    <div
      class="filter-button filter-tag"
      :class="{'_active-filter':value.bidId || value.multibidGroup || value.externalId}"
    >
      Заявка
      <i class="pi pi-angle-down ml-2" />
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <input
              v-model="value.bidId"
              class="form-control mt-2"
              type="text"
              autocomplete="off"
              placeholder="Номер"
            >
          </div>
          <div class="form-group">
            <input
              v-model="value.multibidGroup"
              class="form-control mt-2"
              pattern="\d*"
              type="number"
              autocomplete="off"
              placeholder="Номер группы"
            >
          </div>
          <div
            class="form-group"
            v-if="$store.getters['user/isAdmin']"
          >
            <input
              v-model="value.externalId"
              class="form-control mt-2"
              type="text"
              autocomplete="off"
              placeholder="Внешний номер"
            >
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>
export default {
  name: "FilterBid",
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
