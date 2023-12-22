<template>
  <div>
    <template v-if="bid.status === BidStatusEnum.STATUS_DRAFT.id">
      <button
        @click="passToBank"
        class="btn btn-primary"
      >
        Направить на рассмотрение
      </button>
    </template>
    <template v-if="bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.id">
      <button
        @click="passToBank"
        class="btn btn-primary"
      >
        Вернуть в банк
      </button>
    </template>
    <template v-else-if="bid.status === BidStatusEnum.STATUS_PROPOSAL_SENT.id">
      <button
        @click="goProposalAccepted"
        class="btn btn-primary"
      >
        Принять предложение
      </button>
    </template>
  </div>
</template>

<script>

import {mapGetters} from "vuex";
import {
  BidStatusEnum,
} from "@/js/api/Enums/EnumList";
import ApiBidService from "@/js/api/Bid/BidService";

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
    async save() {
      return ApiBidService.saveBid(this.$store.getters['bid/bid']);
    },
    /**
     * Направить на согласование (Направлено)
     *
     * @returns {*}
     */
    passToBank() {
      this.$loader.show();
      return this.save().then(() => {
        return ApiBidService.passToBank(this.bid).then((status) => {
          this.$store.commit('bid/setBidStatus', status);
        })
      }).catch(e => {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }).finally(() => this.$loader.hide());
    },
    /**
     * Одобрено (согласование)
     *
     * @returns {*}
     */
    goProposalAccepted() {
      this.$loader.show();
      return ApiBidService.goProposalAccepted(this.bid.id).then(() => {
        this.$store.commit('bid/setBidStatus', this.BidStatusEnum.STATUS_PROPOSAL_ACCEPTED.getId());
        this.$toast.success('Предложение принято');
      }).finally(() => this.$loader.hide());
    },
  },
}
</script>
