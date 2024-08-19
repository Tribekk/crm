<template>
  <div class="h-full">
    <div
      v-if="isDealLoaded"
      class="flex h-full lead-panel"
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
      deal: 'crm/deal',
      isDealLoaded: 'crm/isDealLoaded',
    }),
    dealId() {
      return this.$route.query.dealId;
    },
  },
  created() {
    this.loadDepartments()
  },
  methods: {
    ...mapActions({
      loadDeal: 'crm/loadDeal',
      loadDepartments: 'loadDepartments',
    }),
    ...mapMutations({
      resetDeal: 'crm/resetDeal',
    }),
  },
  beforeDestroy() {
    this.resetDeal();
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
