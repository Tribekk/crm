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
    <propose-project-modal
      @apply="proposeProject"
      ref="proposeProjectModal"
    />
  </div>
</template>

<script>
import {mapActions, mapGetters} from "vuex";
import _ from "lodash";
import BidStatusesMixin from '@app/mixins/bid-statuses';
import Document from "@app/Page/Bid/_components/Documents/BidDocument";
import {BidStatusEnum} from "@/js/api/Enums/EnumList";
import ProposeProjectModal from "@app/modules/Client/Bid/New/Offer/ProposeProjectModal";
import ApiBidService from "@/js/api/Bid/BidService";

export default {
  name: "Offer",
  components: {
    ProposeProjectModal,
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
      loadOfferPackage: 'bid/loadOfferPackage',
      loadBid: 'bid/loadBid',
    }),
    async proposeProject({file, comment}) {
      this.$loader.show();
      try {
        const status = await ApiBidService.proposeProject(this.bid.id, {file, comment, name: 'doc_bg_project'});
        this.$store.commit('bid/setBidStatus', status);
        this.$store.dispatch('bid/loadDocuments', this.bid.id);
        this.$toast.success('Проект успешно направлен');
        this.$refs.proposeProjectModal.hide();
        this.loadOfferPackage(this.bid.id);
      } catch (e) {
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },
  }
}
</script>
