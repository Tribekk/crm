<template>
  <v-dropdown>
    <div class="filter-button filter-tag" :class="{'_active-filter':value}">
      Агент
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="form-group">
        <input
          @input="e => $emit('input', e.target.value)"
          :value="value"
          class="_md_small"
          type="text"
          autocomplete="off"
          placeholder="Наименование"
        >
      </div>
    </template>

  </v-dropdown>
</template>

<script>
import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";

export default {
  name: "Agent",
  components: {SvgArrowDown},
  props: {
    value: {
      required: false,
      type: String,
    }
  },
}
</script>
