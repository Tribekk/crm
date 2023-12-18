<template>
  <div>
    <template v-if="hasOfferDocuments">

      <div v-if="bid.status === BidStatusEnum.STATUS_PROPOSAL_SENT.getId()" class="alert alert-success">
        Поздравляем! Ваша заявка одобрена. Ниже вы можете ознакомиться с документами
      </div>

      <div v-else-if="bid.status === BidStatusEnum.STATUS_RELEASED.getId()" class="alert alert-success">
        Поздравляем! Выша заявка выдана. Можете ознакомится с документами
      </div>

      <div v-for="(document, i) in packages.offer" :key="`${document.name}.${document.bidId}`" class="row">
        <div class="col-12">
          <document-wrapper
            :bid-id="bid.id"
            :document="document"
            :is-editable="false"
          >
          </document-wrapper>
        </div>
      </div>
    </template>
    <template v-else>
      <div class="alert alert-warning">
        Не удалось получить документы предложения
      </div>
    </template>
  </div>
</template>

<script>
import {mapActions, mapGetters} from "vuex";
import _ from "lodash";
import BidStatusesMixin from '@app/mixins/bid-statuses';
import DocumentWrapper from "@app/modules/Client/Bid/New/Documents/DocumentWrapper/DocumentWrapper.vue";
import {BidStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "Offer",
  components: {
    DocumentWrapper
  },
  mixins: [BidStatusesMixin],
  data() {
    return {}
  },
  computed: {
    BidStatusEnum() {
      return BidStatusEnum
    },
    ...mapGetters({
      bid: 'bid/bid',
      packages: 'bid/packages',
      // commission: 'bid/commission',
      // integrationSettings: 'bid/integrationSettings',
      // wallet: 'bid/wallet',
    }),
    hasOfferDocuments() {
      return !_.isEmpty(this.packages.offer);
    },
  },
  methods: {
    ...mapActions({
      loadOfferPackage: 'bid/loadOfferPackage',
      loadBid: 'bid/loadBid',
    }),
  }
}
</script>
