<template>
  <div>
    <span v-if="use('dashboard')" v-tooltip="'Дашборд'" class="ml-2 inline-block vertical-align-middle">
      <yo-button :class="{'btn-info': isDashboard}" class="btn-sm" @click="update('dashboard')">
        <i class="pi pi-th-large"/>
      </yo-button>
    </span>
    <span v-if="use('table')" v-tooltip="'Список'" class="ml-1 inline-block vertical-align-middle">
      <yo-button :class="{'btn-info': isTable}" class="btn-sm" @click="update('table')">
        <i class="pi pi-table"/>
      </yo-button>
    </span>
    <span v-if="use('calendar')" v-tooltip="'Календарь'" class="ml-1 inline-block vertical-align-middle">
      <yo-button :class="{'btn-info': isCalendar}" class="btn-sm" @click="update('calendar')">
        <i class="pi pi-calendar"/>
      </yo-button>
    </span>
  </div>
</template>

<script>
import {remember, storage} from "@/js/api/utils/storage";

export default {
  name: 'ViewStyle',
  props: {
    value: {
      type: String,
      required: true,
    },
    includes: {
      type: Array,
      default: () => ['dashboard', 'table']
    },
  },
  async mounted() {
    const view = storage('ui.view-style', this.includes[0]);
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
    isCalendar() {
      return this.value === 'calendar';
    },
  },
  methods: {
    use(view) {
      return this.includes.includes(view)
    },
    update(view) {
      remember('ui.view-style', view)
      this.$emit('change', view)
    },
  },
}
</script>

