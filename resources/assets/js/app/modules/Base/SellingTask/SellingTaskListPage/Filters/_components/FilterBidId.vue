<template>
  <v-dropdown>
    <div
      class="filter-button filter-tag"
      :class="{'_active-filter':model}"
    >
      Номер заявки
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="form-group">
            <input
              v-model="model"
              class="form-control mt-2"
              type="text"
              autocomplete="off"
              placeholder="Номер заявки"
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
  name: "FilterBidId",
  components: {SvgArrowDown},
  props: {
    value: {
      required: true,
    }
  },
  computed: {
    model: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
      }
    }
  }
}
</script>
