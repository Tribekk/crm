<template>
  <div class="row mt-2">
    <div class="col-sm-1 mt-4">
      <yo-checkbox
        v-model="offer.is_selected"
        :disabled="!enabled"
        class="mt-5"
        v-tooltip="{content:'Выбрать предложение'}"
        @input="toggleSelect"
      />
    </div>
    <div class="col-sm-4">
      <yo-validation v-slot="validation" :rules="{ required: true }">
        <yo-input
          v-model="offer.bank"
          :has-errors="validation.hasErrors"
          label="Банк"
          disabled="true"
        />
      </yo-validation>
    </div>
    <div class="col-sm-3">
      <yo-validation v-slot="validation" :rules="{ required: true }">
        <yo-input-numeric
          v-model="offer.tariff_value"
          :has-errors="validation.hasErrors"
          label="Тариф, % годовых"
          disabled="true"
          :precision="2"
        />
      </yo-validation>
      <div class="text-right text-gray-400">
        <small v-tooltip="{content: 'Итоговая комиссия'}">₽ {{ offer.final_commission }}</small>
      </div>
    </div>
    <div class="col-sm-4">
      <yo-validation v-slot="validation" :rules="{ required: true }">
        <yo-input-numeric
          v-model="offer.reward_percent"
          :has-errors="validation.hasErrors"
          label="КВ, %"
          disabled="true"
          :precision="2"
        />
      </yo-validation>
      <div class="text-right text-gray-400">
        <small v-tooltip="{content: 'Комиссия агента'}">₽ {{ offer.reward_value }}</small>
      </div>
    </div>
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import {
  BidStatusEnum,
} from "@/js/api/Enums/EnumList";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import ApiBidOfferService from "@/js/api/Bid/BidOfferService";
import YoInputNumeric from "@app/components/_ui/YoInputNumeric.vue";

export default {
  name: "SingleOffer",
  components: {YoInputNumeric, YoValidation},
  props: {
    offer: {
      type: Object,
      required: true,
    },
  },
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
    enabled() {
      return BidStatusEnum.from(this.bid.status).in(
        BidStatusEnum.STATUS_PROPOSAL_SENT,
      );
    },
  },
  methods: {
    toggleSelect() {
      ApiBidOfferService.toggleSelect(this.offer.id).then(async (offer) => {
        this.$loader.show();
        await this.$store.dispatch('bid/loadOffers', this.bid.id);
        this.$loader.show();
      }).finally(() => this.$loader.hide());
    },
    // updateBank() {
    //   ApiBidOfferService.updateBank(this.offer.id, this.offer.bank).then((offer) => {
    //     this.$store.commit('bid/updateOffer', offer);
    //   }).finally(() => this.$loader.hide());
    // },
    // updateTariffValue() {
    //   ApiBidOfferService.updateTariffValue(this.offer.id, this.offer.tariff_value).then((offer) => {
    //     this.$store.commit('bid/updateOffer', offer);
    //   }).finally(() => this.$loader.hide());
    // },
    // updateRewardPercent() {
    //   ApiBidOfferService.updateRewardPercent(this.offer.id, this.offer.reward_percent).then((offer) => {
    //     this.$store.commit('bid/updateOffer', offer);
    //   }).finally(() => this.$loader.hide());
    // },
  },
}
</script>
