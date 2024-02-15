<template>
  <div v-if="show">
    <accordion :isExpanded="true">
      <div class="row">
        <div class="col-12 mb-2">
          <b>{{ offers.length < 2 ? 'Предложение' : 'Предложения' }}</b>
        </div>
      </div>
      <single-offer v-for="offer in offers" :key="offer.id" :offer="offer" />
      <div v-if="enabled" class="row">
        <div class="col-12 text-right mt-4">
          <yo-button
            @click="create"
            class="btn-outline-primary"
            v-tooltip="{content:'Добавить предложение от банка'}"
          >
            Добавить банк
          </yo-button>
        </div>
      </div>
    </accordion>
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import {
  BidStatusEnum,
} from "@/js/api/Enums/EnumList";
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import SingleOffer from "@app/Page/Bid/Show/Manager/Index/SingleOffer.vue";
import ApiBidOfferService from "@/js/api/Bid/BidOfferService";

export default {
  name: "BidOffers",
  components: {SingleOffer, Accordion},
  data() {
    return {
      BidStatusEnum,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      offers: 'bid/offers',
    }),
    show() {
      return BidStatusEnum.from(this.bid.status).in(
        BidStatusEnum.STATUS_PROPOSAL_PREPARATION,
        BidStatusEnum.STATUS_MATCHING,
        BidStatusEnum.STATUS_PROPOSAL_SENT,
        BidStatusEnum.STATUS_MATCHING,
        BidStatusEnum.STATUS_PROPOSAL_ACCEPTED,
        BidStatusEnum.STATUS_WAITING_SIGNING,
        BidStatusEnum.STATUS_RELEASED,
      );
    },
    enabled() {
      return BidStatusEnum.from(this.bid.status).in(
        BidStatusEnum.STATUS_PROPOSAL_PREPARATION,
      );
    },
  },
  mounted() {
    this.getCommission();
  },
  methods: {
    getCommission() {
      this.$store.dispatch('bid/loadOffers', this.bid.id);
    },
    create() {
      ApiBidOfferService.create(this.bid.id).then((offer) => {
        this.$store.commit('bid/pushOffer', offer);
      }).finally(() => this.$loader.hide());
    },
  },
}
</script>
