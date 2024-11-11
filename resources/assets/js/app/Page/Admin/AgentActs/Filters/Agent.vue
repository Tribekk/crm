<template>
  <v-dropdown>
    <div class="filter-button filter-tag" :class="{'_active-filter':value}">
      Агент
      <i class="pi pi-angle-down ml-2" />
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

export default {
  name: "Agent",
  props: {
    value: {
      required: false,
      type: String,
    }
  },
}
</script>
