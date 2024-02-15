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
            Добавить предложение от банка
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
import SingleOffer from "@app/modules/Client/Bid/New/SingleOffer.vue";
import ApiBidOfferService from "@/js/api/Bid/BidOfferService";
import PromptModal from "@app/components/_ui/Modals/PromptModal";

export default {
  name: "BidOffers",
  components: {SingleOffer, Accordion},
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
      offers: 'bid/offers',
      enabled() {
        return BidStatusEnum.from(this.bid.status).in(
          BidStatusEnum.STATUS_PROPOSAL_SENT,
        );
      },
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
  },
  mounted() {
    this.getCommission();
  },
  methods: {
    getCommission() {
      this.$store.dispatch('bid/loadOffers', this.bid.id);
    },
    create() {
      return PromptModal.show({
        title: 'Добавить банк',
        message: 'Вы можете добавить свой банк в список предложений. ' +
          'Необходимо будет скорректировать ставку банка и указать желаемый КВ',
        allowSendOnEmpty: false,
        confirmText: 'Добавить банк',
        declineText: 'Отменить',
        placeholder: 'Наименование банка',
        isString: true,
        confirmHandler: async (bank) => {
          PromptModal.hide();
          this.$loader.show();
          await ApiBidOfferService.create(this.bid.id, bank);
          await this.getCommission();
          this.$loader.hide();
        },
        clickOutside: false,
      });
    },
  },
}
</script>
