<template>
  <div class="row mt-2">
    <div class="col-sm-4">
      <yo-validation v-slot="validation" :rules="{ required: true }">
        <yo-input
          v-model="offer.bank"
          :has-errors="validation.hasErrors"
          label="Банк"
          :disabled="!enabled"
          @change="updateBank"
        />
      </yo-validation>
    </div>
    <div class="col-sm-4">
      <yo-validation v-slot="validation" :rules="{ required: true }">
        <yo-input-numeric
          v-model="offer.tariff_value"
          :has-errors="validation.hasErrors"
          label="Тариф, % годовых"
          :disabled="!enabled"
          :precision="2"
          @change="updateTariffValue"
        />
      </yo-validation>
      <div class="text-right text-gray-400">
        <small v-tooltip="{content: 'Итоговая комиссия'}">₽ {{ offer.final_commission }}</small>
      </div>
    </div>
    <div :class="{'col-sm-4': offers.length < 2, 'col-sm-3': offers.length > 1}">
      <yo-validation v-slot="validation" :rules="{ required: true }">
        <yo-input-numeric
          v-model="offer.reward_percent"
          :has-errors="validation.hasErrors"
          label="КВ, %"
          :disabled="!enabled"
          :precision="2"
          @change="updateRewardPercent"
        />
      </yo-validation>
      <div class="text-right text-gray-400">
        <small v-tooltip="{content: 'Комиссия агента'}">₽ {{ offer.reward_value }}</small>
      </div>
    </div>
    <div v-if="offers.length > 1" class="col-sm-1 pt-2 text-right">
      <yo-button
        @click="remove"
        class="mt-4 btn-link btn-outline-danger"
        v-tooltip="{content:'Удалить предложение'}"
        :disabled="!enabled"
      >
        <svg-trash />
      </yo-button>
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
import SvgTrash from "@app/components/svg/SvgTrash.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";

export default {
  name: "SingleOffer",
  components: {SvgTrash, YoInputNumeric, YoValidation},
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
        BidStatusEnum.STATUS_PROPOSAL_PREPARATION,
        BidStatusEnum.STATUS_MATCHING,
      );
    },
  },
  methods: {
    updateBank() {
      ApiBidOfferService.updateBank(this.offer.id, this.offer.bank).then((offer) => {
        this.$store.commit('bid/updateOffer', offer);
      }).finally(() => this.$loader.hide());
    },
    updateTariffValue() {
      ApiBidOfferService.updateTariffValue(this.offer.id, this.offer.tariff_value).then((offer) => {
        this.$store.commit('bid/updateOffer', offer);
      }).finally(() => this.$loader.hide());
    },
    updateRewardPercent() {
      ApiBidOfferService.updateRewardPercent(this.offer.id, this.offer.reward_percent).then((offer) => {
        this.$store.commit('bid/updateOffer', offer);
      }).finally(() => this.$loader.hide());
    },
    remove() {
      return ConfirmModal.show({
        title: 'Удаление предложения',
        message: 'Вы уверены, что хотите удалить предложение?',
        confirmText: 'Да',
        confirmHandler: () => {
          ConfirmModal.hide();
          ApiBidOfferService.remove(this.offer.id).then(() => {
            this.$store.commit('bid/removeOffer', this.offer);
          }).finally(() => this.$loader.hide());
        }
      });
    },
  },
}
</script>
