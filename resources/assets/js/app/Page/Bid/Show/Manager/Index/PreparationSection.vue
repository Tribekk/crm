<template>
  <div v-if="showPreparationSection">
    <accordion :isExpanded="true">
      <div class="row">
        <div class="col-sm-4">
          <yo-validation v-slot="validation" :rules="{ required: true }">
            <yo-input
              v-model="commission.bank"
              :has-errors="validation.hasErrors"
              label="Банк"
              :disabled="!enabledPreparationSection"
              @change="updateBank"
            />
          </yo-validation>
        </div>
        <div class="col-sm-4">
          <yo-validation v-slot="validation" :rules="{ required: true }">
            <yo-input-numeric
              v-model="commission.tariff_value"
              :has-errors="validation.hasErrors"
              label="Тариф, % годовых"
              :disabled="!enabledPreparationSection"
              :precision="2"
              @change="updateTariffValue"
            />
          </yo-validation>
          <div class="text-right text-gray-400">
            <small v-tooltip="{content: 'Итоговая комиссия'}">₽ {{ commission.final_commission }}</small>
          </div>
        </div>
        <div class="col-sm-4">
          <yo-validation v-slot="validation" :rules="{ required: true }">
            <yo-input-numeric
              v-model="commission.final_reward_percent"
              :has-errors="validation.hasErrors"
              label="КВ, %"
              :disabled="!enabledPreparationSection"
              :precision="2"
              @change="updateRewardPercent"
            />
          </yo-validation>
          <div class="text-right text-gray-400">
            <small v-tooltip="{content: 'Комиссия агента'}">₽ {{ commission.final_reward }}</small>
          </div>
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
import YoValidation from "@app/components/_ui/YoValidation.vue";
import ApiBidCommissionService from "@/js/api/Bid/BidCommissionService";
import YoInputNumeric from "@app/components/_ui/YoInputNumeric.vue";

export default {
  name: "PreparationSection",
  components: {YoInputNumeric, YoValidation, Accordion},
  mixins: [],
  filters: {},
  data() {
    return {
      commission: {
        bank: null,
        tariff_value: 2,
        tariff_type: 'PPY',
        final_commission: 0,
        basic_commission: 0,
        final_reward_percent: 50,
        final_reward: 0,
      },
      BidStatusEnum,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
    showPreparationSection() {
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
    enabledPreparationSection() {
      return BidStatusEnum.from(this.bid.status).in(
        BidStatusEnum.STATUS_PROPOSAL_PREPARATION,
        BidStatusEnum.STATUS_MATCHING,
      );
    },
  },
  mounted() {
    this.getCommission();
  },
  methods: {
    getCommission() {
      this.$store.dispatch('bid/loadCommission', this.bid.id).then((commission) => {
        this.commission = { ...commission };
        this.tariff_value = this.commission.tariff_value;
        this.final_reward_percent = this.commission.final_reward_percent;
      }).finally(() => this.$loader.hide());
    },
    updateBank() {
      ApiBidCommissionService.updateBank(this.bid.id, this.commission.bank).then((commission) => {
        this.commission = { ...commission };
        this.$store.commit('bid/fillCommission', {commission});
      }).finally(() => this.$loader.hide());
    },
    updateTariffValue() {
      ApiBidCommissionService.updateTariffValue(this.bid.id, this.commission.tariff_value).then((commission) => {
        this.commission = { ...commission };
        this.$store.commit('bid/fillCommission', {commission});
      }).finally(() => this.$loader.hide());
    },
    updateRewardPercent() {
      ApiBidCommissionService.updateRewardPercent(this.bid.id, this.commission.final_reward_percent).then((commission) => {
        this.commission = { ...commission };
        this.$store.commit('bid/fillCommission', {commission});
      }).finally(() => this.$loader.hide());
    },
  },
}
</script>
