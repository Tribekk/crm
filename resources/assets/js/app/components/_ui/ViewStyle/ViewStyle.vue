<template>
  <div>
    <span class="ml-2 inline-block vertical-align-middle" v-tooltip="'Дашборд'">
      <yo-button class="btn-sm" :class="{'btn-info': isDashboard}" @click="update('dashboard')">
        <i class="pi pi-th-large"/>
      </yo-button>
    </span>
    <span class="ml-1 inline-block vertical-align-middle" v-tooltip="'Список'">
      <yo-button class="btn-sm" :class="{'btn-info': isTable}" @click="update('table')">
        <i class="pi pi-table"/>
      </yo-button>
    </span>
  </div>
</template>

<script>

import YoField from "@app/components/_ui/YoField.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoMultiSelect from "@app/components/_ui/YoMultiSelect.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import YoDateRange from "@app/components/_ui/YoDateRange.vue";

export default {
  name: 'ViewStyle',
  components: {
    YoDateRange,
    YoDatePicker,
    YoMultiSelect,
    YoSelect,
    YoField
  },
  props: {
    value: {
      type: String,
      required: true,
    },
  },
  async mounted() {
    const view = localStorage.getItem('ui.view-style') ?? this.value;
    if (view !== this.value) {
      this.update(view);
    }
  },
  computed: {
    isDashboard() {
      return this.value === 'dashboard';
    },
    isTable() {
      return this.value === 'table';
    },
  },
  methods: {
    update(view) {
      localStorage.setItem('ui.view-style', view);
      this.$emit('change', view);
    },
  },
};
</script>

