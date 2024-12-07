<template>
  <div>
    <div class="row mb-1">
      <div class="col-12 text-right">
        <button @click="toggleShowFilter" class="btn btn-sm mr-1" :class="{ 'btn-info': isShowFilter }">
          <i class="pi pi-search text-black text-sm mx-1"></i>
        </button>
        <button @click="toggleShowColumns" class="btn btn-sm" :class="{ 'btn-info': isShowColumns }">
          <i class="pi pi-wrench text-black text-sm mx-1"></i>
        </button>
      </div>
    </div>
    <smart-filter
      v-show="isShowFilter"
      :list="filterList"
      :name="name"
      :disabled="disabled"
      @change="filterChange"
      @hide="toggleShowFilter"
      ref="smartFilter"
    />
    <columns-manager
      v-show="isShowColumns"
      :list="columnsList"
      :default="defaultColumnsList"
      :name="name"
      :disabled="disabled"
      @change="columnsChange"
      @hide="toggleShowColumns"
    />
  </div>
</template>

<script>

import SmartFilter from "@app/components/_ui/TableManagement/SmartFilter.vue";
import ColumnsManager from "@app/components/_ui/TableManagement/ColumnsManager.vue";

export default {
  name: 'TableManagement',
  components: {
    ColumnsManager,
    SmartFilter,
  },
  props: {
    filterList: {
      type: Object,
      required: true,
    },
    columnsList: {
      type: Array,
      required: true,
    },
    defaultColumnsList: {
      type: Array,
      required: true,
    },
    name: {
      type: String,
      required: true,
    },
    disabled: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      isShowFilter: false,
      isShowColumns: false,
    };
  },
  created() {
    this.isShowFilter = (localStorage.getItem(this.storageKeyFilterShow) ?? 'false') === 'true';
    this.isShowColumns = (localStorage.getItem(this.storageKeyColumnsShow) ?? 'false') === 'true';
  },
  computed: {
    storageKeyFilterShow() {
      return `${this.name}.filter.show`;
    },
    storageKeyColumnsShow() {
      return `${this.name}.columns.show`;
    },
  },
  methods: {
    filterChange(filter) {
      this.$emit('filter', filter);
    },
    columnsChange(columns) {
      this.$emit('columns', columns);
    },
    toggleShowFilter() {
      this.isShowFilter = !this.isShowFilter;
      localStorage.setItem(this.storageKeyFilterShow, this.isShowFilter);
    },
    toggleShowColumns() {
      this.isShowColumns = !this.isShowColumns;
      localStorage.setItem(this.storageKeyColumnsShow, this.isShowColumns);
    },
    filterTypes(type) {
      const used = this.items.filter(item => item.filter !== type).map(item => item.filter);
      return Object.values(this.list).filter(item => !used.includes(item.value));
    },
    filterClear() {
      this.$refs.smartFilter.clearFilter();
    },
    queryFilter(items) {
      this.$refs.smartFilter.queryFilter(items);
    },
  },
};
</script>

