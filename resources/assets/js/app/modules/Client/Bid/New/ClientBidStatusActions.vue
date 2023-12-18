<template>
  <div>
    <template v-if="bid.status === BidStatusEnum.STATUS_PROPOSAL_SENT.id">
      <button
        @click="goProposalAccepted"
        class="btn btn-primary"
      >
        Предложение принято
      </button>
    </template>
  </div>
</template>

<script>

import {mapGetters} from "vuex";
import {
  BidStatusEnum,
} from "@/js/api/Enums/EnumList";
import ApiBidService from "@/js/api/BidService";

export default {
  name: "ClientBidStatusActions",
  components: {},
  mixins: [],
  filters: {},
  data() {
    return {
      BidStatusEnum,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
  },
  methods: {
    /**
     * Одобрено (согласование)
     *
     * @returns {*}
     */
    goProposalAccepted() {
      return ApiBidService.goProposalAccepted(this.bid.id).then(() => {
        this.$store.commit('bid/setBidStatus', this.BidStatusEnum.STATUS_PROPOSAL_ACCEPTED.getId());
        this.$toast.success('Предложение принято');
      }).finally(() => this.$loader.hide());
    },
  },
}
</script>
