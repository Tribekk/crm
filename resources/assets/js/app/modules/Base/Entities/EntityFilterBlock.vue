<template>
  <div class="list-filter">
    <div class="flex flex-wrap gap-3">
      <filter-name v-model="filter"/>
      <filter-inn v-model="filter"/>
      <filter-address v-model="filter"/>
    </div>
    <div class="flex flex-wrap gap-3 mt-3">
      <div v-if="!isCleanSort" @click="resetSort" class="filter-button filter-button-reset">
        Сбросить сортировку
      </div>
      <div v-if="!isCleanFilters" @click="resetFilter" class="filter-button filter-button-reset">
        Сбросить фильтр
      </div>
    </div>
  </div>
</template>

<script>

import FilterInn from "@app/modules/Base/Entities/Filter/FilterInn.vue";
import FilterName from "@app/modules/Base/Entities/Filter/FilterName.vue";
import FilterAddress from "@app/modules/Base/Entities/Filter/FilterAddress.vue";

export default {
  name: "BidsFilterBlock",
  components: {
    FilterInn,
    FilterName,
    FilterAddress,
  },
  props: {
    filter: {
      required: true,
      type: Object
    },
    statusAmount: {
      type: Array
    },
    resetSort: {
      type: Function
    },
    resetFilter: {
      type: Function
    },
    isCleanSort: {
      type: Boolean
    },
    isCleanFilters: {
      type: Boolean
    }
  },
}
</script>

<style lang="scss" scoped>


</style>
