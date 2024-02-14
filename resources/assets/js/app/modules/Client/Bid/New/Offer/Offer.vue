<template>
  <div>
    <template v-if="hasOfferDocuments">
      <div v-if="bid.status === BidStatusEnum.STATUS_PROPOSAL_SENT.getId()" class="alert alert-success">
        Поздравляем! Ваша заявка одобрена. Ниже вы можете ознакомиться с документами
      </div>
      <div v-else-if="bid.status === BidStatusEnum.STATUS_RELEASED.getId()" class="alert alert-success">
        Поздравляем! Выша заявка выдана. Можете ознакомится с документами
      </div>
      <div v-for="(document, i) in packages.offer" :key="`${document.id}`" class="row">
        <div class="col-12">
          <document :value="document"/>
        </div>
      </div>
    </template>
    <template v-else>
      <div class="alert alert-warning">
        Не удалось получить список документов
      </div>
    </template>
  </div>
</template>

<script>
import {mapActions, mapGetters} from "vuex";
import _ from "lodash";
import BidStatusesMixin from '@app/mixins/bid-statuses';
import Document from "@app/Page/Bid/_components/Documents/BidDocument";
import {BidStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  name: "Offer",
  components: {
    Document,
  },
  mixins: [BidStatusesMixin],
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      packages: 'bid/packages',
    }),
    BidStatusEnum() {
      return BidStatusEnum
    },
    hasOfferDocuments() {
      return !_.isEmpty(this.packages.offer);
    },
  },
  methods: {
    ...mapActions({
      loadBid: 'bid/loadBid',
    }),
  }
}
</script>
