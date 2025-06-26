<template>
  <div class="flex items-center">
    <v-dropdown ref="agentSelect">
      <button :disabled="disabled" class="btn btn-sm ">
        <span v-if="!selected">Агент не выбран</span>
        <span v-else>{{ selectedAgentName }}</span>
      </button>
      <template #popper>
        <div class="dropdown-menu">
          <div class="dropdown-content p-0">
            <div class="p-2">
              <input v-model="optionsQuery" class="form-control form-control-sm" placeholder="поиск" type="text">
            </div>
            <div class="property-list text-sm">
              <div v-for="(agent, i) in filterOptions" :key="i" @click="select(agent.id)">
                <div :class="{selected: isSelected(agent.id)}" class="dropdown-item">
                  <div class="px-3">{{ agent.name }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </template>
    </v-dropdown>
  </div>
</template>

<script>

export default {
  name: "AgentSelect",
  props: {
    value: {
      required: true
    },
    options: {
      type: Array,
      required: true
    },
    disabled: {
      required: false,
      default: false,
    },
  },
  computed: {
    filterOptions() {
      const options = this.options.filter(option => !!option.name)
      if (!this.optionsQuery) return options
      return options.filter(option => option.name.toLowerCase().includes(this.optionsQuery.toLowerCase()))
    },
    selectedAgentName() {
      const agent = this.options.find(agent => agent.id === this.selected)
      return agent ? agent.name : null
    },
  },
  data() {
    return {
      optionsQuery: '',
      selected: null,
    }
  },
  async created() {
    this.init();
  },
  methods: {
    select(agentId) {
      this.selected = agentId;
      this.$emit('change', this.selected);
      this.$refs.agentSelect.hide()
    },
    isSelected(agentId) {
      return this.selected === agentId;
    },
    init() {
      this.selected = this.value ?? null;
    },
  },
  watch: {
    value() {
      this.init();
    },
  }
}
</script>
