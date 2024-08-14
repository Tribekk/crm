<template>
  <div class="h-full">
    <div
      v-if="isDealLoaded"
      class="flex gap-4 h-full lead-panel"
    >
      <info-block/>
      <right-block/>
    </div>
  </div>
</template>
<script>
import InfoBlock from "./InfoBlock/InfoBlock.vue";
import RightBlock from "./RightBlock/RightBlock.vue";
import {mapActions, mapGetters, mapMutations} from "vuex";

export default {
  name: "Deal",
  components: {RightBlock, InfoBlock},
  computed: {
    ...mapGetters({
      deal: 'crm/currentDeal',
      isDealLoaded: 'crm/isCurrentDealLoaded',
    }),
    dealId() {
      return this.$route.query.dealId;
    },
  },
  methods: {
    ...mapActions({
      loadDeal: 'crm/loadCurrentDeal',
    }),
    ...mapMutations({
      resetCurrentDeal: 'crm/resetCurrentDeal',
    }),
  },
  beforeDestroy() {
    this.resetCurrentDeal();
  },
  watch: {
    dealId: {
      immediate: true,
      handler(dealId) {
        if (dealId) {
          this.loadDeal(dealId);
        }
      }
    }
  }
}
</script>

<style scoped lang="scss">

</style>
