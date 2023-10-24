<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':value.purchase}"
      class="filter-button filter-tag"
    >
      Закупка
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <input
              v-model="value.purchase"
              class="form-control"
              pattern="\d*"
              type="number"
              autocomplete="off"
              placeholder="Номер закупки"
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
  name: "FilterPurchase",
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
