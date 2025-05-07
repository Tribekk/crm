<template>
  <div class="content">
    <div class="flex justify-space-between mb-4">
      <div>
        <h1 class="inline-block vertical-align-middle">Сделки</h1>
      </div>
      <div class="text-right flex item-center gap-2">
        <div>
          <button @click="showAddDealModal" class="yo-control yo-button btn btn-sm" v-tooltip="'Добавить сделку'">
            Добавить сделку
          </button>
        </div>
        <deal-list-settings @change="viewOnChange"/>
      </div>
    </div>
    <!-- Фильтр -->
    <deals-filter ref="dealsFilter" @change="filterOnChange"/>
    <!-- Список -->
    <deals-table-view
      :columns="columns"
      :filter="filter"
      @add="$emit('add')"
      @clear="$refs.dealsFilter.clear()"
    />
  </div>
</template>
<script>

import DealsFilter from "@app/modules/CRM/Deals/DealList/DealsFilter.vue";
import DealListSettings from "@app/modules/CRM/Deals/DealList/DealsListSettings.vue";
import DealsTableView from "@app/modules/CRM/Deals/DealList/DealsTableView.vue";

export default {
  name: "Deals",
  components: {
    DealsTableView,
    DealListSettings,
    DealsFilter,
  },
  data() {
    return {
      filter: {},
      columns: [],
    }
  },
  methods: {
    showAddDealModal() {
      this.$router.push({name: 'crm-new-deal',})
    },
    filterOnChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return
      }
      this.filter = {...value}
    },
    viewOnChange(value) {
      this.columns = value.columns
    },
  },
}
</script>
