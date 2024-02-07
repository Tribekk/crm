<template>
  <div>
    <agent-single-act v-for="(act, index) in acts"
                      :key="index"
                      :act="act"
                      @change="item => onChange(item, index)"
    />
  </div>
</template>

<script>

import AgentSingleAct from "@app/Page/Admin/AgentActs/List/AgentSingleAct.vue";

export default {
  name: "AgentActs",
  components: {AgentSingleAct},
  props: {
    acts: {
      type: Array,
      required: true
    },
  },
  methods: {
    onChange(act, index) {
      this.acts.splice(index, 1, act);
    },
  },
}
</script>

