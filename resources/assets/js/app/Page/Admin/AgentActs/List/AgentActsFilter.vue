<template>
  <div class="form-group mb-4">
    <input
      v-model="filter.agentName"
      type="text"
      class="form-control w-full box px-2"
      placeholder="Поиск актов агента"
      @input="filterAgentNameOnChange"
    >
    <div class="text-right text-gray-400">
      <yo-button
        @click="filterAgentNameClear"
        label="очистить"
        class-list="btn-sm mt-1"
      />
    </div>
  </div>
</template>

<script>
import {debounce} from "lodash";

export default {
  name: "AgentActsFilter",
  data() {
    return {
      filter: {
        agentName: null,
      },
    }
  },
  async created() {
    const localFilter = JSON.parse(localStorage.getItem(this.cacheName + '.filter'));
    this.filter.agentName = localFilter?.agentName || this.filter.agentName;
    this.update();
  },
  methods: {
    filterAgentNameClear() {
      this.filter.agentName = null;
      this.update();
    },
    filterAgentNameOnChange: debounce(function (e) {
        this.update();
      }, 500
    ),
    update() {
      localStorage.setItem(this.cacheName + '.filter', JSON.stringify(this.filter));
      this.$emit('change', this.filter);
    },
  },
}
</script>

