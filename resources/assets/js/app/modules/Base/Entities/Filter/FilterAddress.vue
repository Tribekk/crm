<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':value.inn || value.name}"
      class="filter-button filter-tag"
    >
      Адрес
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <input
              v-model="value.address"
              class="_md_small form-control"
              type="text"
              autocomplete="off"
              placeholder="Адрес"
            >
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>

import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";

export default {
  name: "FilterInn",
  components: {SvgArrowDown,},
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
