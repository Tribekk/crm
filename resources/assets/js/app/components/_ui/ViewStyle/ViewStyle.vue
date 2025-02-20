<template>
  <div>
    <span v-tooltip="'Дашборд'" class="ml-2 inline-block vertical-align-middle">
      <yo-button :class="{'btn-info': isDashboard}" class="btn-sm" @click="update('dashboard')">
        <i class="pi pi-th-large"/>
      </yo-button>
    </span>
    <span v-tooltip="'Список'" class="ml-1 inline-block vertical-align-middle">
      <yo-button :class="{'btn-info': isTable}" class="btn-sm" @click="update('table')">
        <i class="pi pi-table"/>
      </yo-button>
    </span>
  </div>
</template>

<script>

import YoField from "@app/components/_ui/YoField.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import DateRange from "@app/components/_ui/DateRange.vue";

export default {
  name: 'ViewStyle',
  components: {
    DateRange,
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

