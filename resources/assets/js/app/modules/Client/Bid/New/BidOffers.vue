<template>
  <div>
    <accordion :isExpanded="true">
      <div class="row">
        <div class="col-12 mb-2">
          <b>{{ offers.length < 2 ? 'Предложение' : 'Предложения' }}</b>
        </div>
      </div>
      <single-offer
        v-for="offer in offers"
        :key="offer.id"
        :offer="offer"
        :banks="banks"
      />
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
import DirectoryModal from "@app/components/_ui/Modals/DirectoryModal";
import BanksDirectoryService from "@/js/api/Directories/BanksDirectoryService";

export default {
  name: "BidOffers",
  components: {SingleOffer, Accordion},
  mixins: [],
  filters: {},
  data() {
    return {
      BidStatusEnum,
      banks: [],
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      offers: 'bid/offers',
    }),
    enabled() {
      return BidStatusEnum.from(this.bid.status).in(
        BidStatusEnum.STATUS_PROPOSAL_SENT,
      );
    },
  },
  async mounted() {
    await this.loadBanks();
    this.getCommission();
  },
  methods: {
    /**
     * Список доступных банков
     *
     * @returns {Promise<void>}
     */
    async loadBanks() {
      this.banks = await BanksDirectoryService.index();
    },
    /**
     * Список предложений
     */
    getCommission() {
      this.$store.dispatch('bid/loadOffers', this.bid.id);
    },
    /**
     * Создать запрос на добавление нового банка
     */
    create() {
      return DirectoryModal.show({
        title: 'Добавить банк',
        label: 'Вы можете добавить свой банк в список предложений. ' +
          'Необходимо будет скорректировать ставку банка и указать желаемый КВ',
        confirmText: 'Добавить банк',
        declineText: 'Отменить',
        placeholder: 'Банк',
        directory: this.banks,
        optionKey: 'full_name',
        valueKey: 'id',
        confirmHandler: async (bank) => {
          DirectoryModal.hide();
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
