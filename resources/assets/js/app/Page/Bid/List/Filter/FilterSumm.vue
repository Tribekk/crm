<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':value.sumFrom || value.sumTo}"
      class="filter-button filter-tag"
    >
      Сумма
      <svg-arrow-down width="20"/>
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

import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";

export default {
  name: "FilterSumm",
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
