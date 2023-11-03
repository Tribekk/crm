<template>
  <div class="content-wrapper">
    <ul class="nav nav-tabs mt-4" role="tablist">
      <li class="nav-item" role="presentation">
        <button
          @click="section=0"
          :class="{active:section===0}"
          class="nav-link w-full py-2 cursor-pointer"
          type="button"
          role="tab"
          aria-selected="true"
        >
          Заработок
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button
          @click="section=1"
          :class="{active:section===1}"
          class="nav-link w-full py-2 cursor-pointer"
          type="button"
          role="tab"
        >
          Аналитика по банкам
        </button>
      </li>
    </ul>

    <div class="tab-content w-full border-l border-r border-b">
      <div class="tab-pane p-5 active" role="tabpanel">
        <agent-analytic-profit
          v-if="section === 0"
          :agent="agent"
        />
      </div>
    </div>
  </div>
</template>

<script>
import mixin from "@/modules/Admin/Agents/Show/mixin";
import AgentAnalyticProfit from "@/modules/Admin/Agents/Show/page/Analytics/_components/AgentAnalyticProfit";

export default {
  name: "Analytics",
  components: {AgentAnalyticProfit},
  mixins: [mixin],
  props: {
    agent: {
      type: Object
    },
  },
  filters: {},
  data() {
    return {
      section: 0,

    };
  },
  created() {
    this.loadStat();
  },

  methods: {},
}
</script>

<style scoped>

</style>
