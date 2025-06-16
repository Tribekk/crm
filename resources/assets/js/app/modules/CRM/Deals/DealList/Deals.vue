<template>
  <div class="content">
    <div class="flex justify-between items-center flex-wrap mb-4 gap-4 sm:flex-nowrap">
      <div>
        <h1 class="text-xl font-semibold text-main">Сделки</h1>
      </div>
      <div class="flex items-center gap-2">
        <button
          @click="showAddDealModal"
          class="yo-control yo-button btn btn-sm"
          v-tooltip="'Добавить сделку'"
        >
          Добавить сделку
        </button>
        <deal-list-settings @change="viewOnChange" />
      </div>
    </div>

    <!-- Фильтр -->
    <deals-filter ref="dealsFilter" @change="filterOnChange" />

    <!-- Список -->
    <deals-table-view
      ref="dealsTableView"
      v-if="viewType === 'table'"
      :columns="columns"
      :filter="filter"
      @add="$emit('add')"
      @clear="$refs.dealsFilter.clear()"
    />

    <!-- Канбан -->
    <deals-kanban-view
      ref="dealsKanbanView"
      v-if="viewType === 'kanban'"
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
import DealsKanbanView from "@app/modules/CRM/Deals/DealList/DealsKanbanView.vue";

export default {
  name: "Deals",
  components: {
    DealsKanbanView,
    DealsTableView,
    DealListSettings,
    DealsFilter,
  },
  data() {
    return {
      filter: {},
      columns: [],
      viewType: null,
    }
  },
  methods: {
    showAddDealModal() {
      this.$router.push({name: 'crm-deal-create',})
    },
    filterOnChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return
      }
      this.filter = {...value}
    },
    viewOnChange(value) {
      this.columns = value.columns
      this.viewType = value.viewType
    },
  },
}
</script>
