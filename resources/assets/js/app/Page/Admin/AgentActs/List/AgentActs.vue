<template>
  <div>
    <div v-for="(act, index) in acts" :key="index" class="box mb-5">
      <agent-single-act :act="act" @change="item => onChange(item, index)"/>
    </div>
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

