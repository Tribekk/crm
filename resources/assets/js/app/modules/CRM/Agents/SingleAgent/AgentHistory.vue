<template>
  <div class="p-4 pt-20 flex flex-col w-full border border-gray-300 right-block gap-2 overflow-y-auto">
    <div class="flex-grow-1 gap-3 flex flex-col">
    </div>
  </div>
</template>
<script>

export default {
  name: "AgentHistory",
  data() {
    return {

    };
  },
  async mounted() {
  },
  computed: {
    agentId() {
      return this.$route.params.id
    },
    isNewAgent() {
      return !this.agentId
    },
  },
  methods: {

  },
}
</script>
