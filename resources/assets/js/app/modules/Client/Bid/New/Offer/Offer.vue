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
            <template v-if="showProposeProjectButton(document)" v-slot:buttons>
              <yo-button
                @click="showProposeProjectModal"
                class="btn-primary"
                label="Направить"
              />
            </template>
          </document-wrapper>
        </div>
      </div>
    </template>
    <template v-else>
      <div class="alert alert-warning">
        Не удалось получить документы предложения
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
import DocumentWrapper from "@app/modules/Client/Bid/New/Documents/DocumentWrapper/DocumentWrapper.vue";
import {BidStatusEnum} from "@/js/api/Enums/EnumList";
import ProposeProjectModal from "@app/Page/Bid/Show/Manager/Offer/ProposeProjectModal/ProposeProjectModal.vue";
import DocumentsLeftToUpload from "@app/Page/Bid/Show/Manager/Offer/DocumentsLeftToUpload/DocumentsLeftToUpload.vue";
import ApiBidService from "@/js/api/Bid/BidService";

export default {
  name: "Offer",
  components: {
    DocumentsLeftToUpload,
    ProposeProjectModal,
    DocumentWrapper,
  },
  mixins: [BidStatusesMixin],
  data() {
    return {}
  },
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
    showProposeProjectButton(document) {
      return BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_PROPOSAL_SENT)
        && document.name === 'doc_bg_project';
    },
    showProposeProjectModal() {
      this.$refs.proposeProjectModal.show();
    },
    async proposeProject({file, comment}) {
      this.$loader.show();
      try {
        const status = await ApiBidService.proposeProject(this.bid.id, {file, comment, name: 'doc_bg_project'});
        this.$store.commit('bid/setBidStatus', status);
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
