<template>
  <div class="p-4 mt-2">
    <div v-if="isNewDeal" class="alert alert-secondary">
      Необходимо сохранить сделку
    </div>
    <div v-else>
      <div v-if="dealBids.length === 0" class="alert alert-secondary">
        Для данного лида не было создано ни одной заявки
      </div>
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters} from "vuex";

export default {
  name: "YoFinSection",
  components: {},
  data() {
    return {
    };
  },
  computed: {
    ...mapGetters({
      dealBids: 'deal/dealBids',
    }),
    dealId() {
      return this.$route.params.id
    },
    isNewDeal() {
      return this.$route.name === 'crm-new-deal'
    },
  },
  methods: {
    ...mapActions({
      loadBids: 'deal/loadBids',
      createBid: 'deal/createBid',
    }),
  },
  watch: {
    dealId: {
      immediate: true,
      handler(dealId) {
        if (!this.isNewDeal && dealId) {
          this.loadBids(dealId);
        }
      }
    }
  }
}
</script>

<style scoped lang="scss">

</style>
