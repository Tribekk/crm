<template>
  <modal ref="changeAgentRateModal">

    <template v-slot:title>
      Условия агента
    </template>

    <template v-slot:body>

      <div class="reward-block">
        <div class="grid grid-cols-12 gap-4 items-end">
          <div class="col-span-6 sm:col-span-4">
            <div class="form-group">
              <label>КВ, %</label>
              <currency-input
                v-model="ratePercent"
                type="text"
                class="form-control"
              />
            </div>
          </div>

          <div class="col-span-6 sm:col-span-4">
            <div class="form-group">
              <label>КВ прев, %</label>
              <currency-input
                v-model="excessPercent"
                type="text"
                class="form-control"
              />
            </div>
          </div>
        </div>
      </div>

      <div class="flex gap-2 mt-4">
        <button @click="apply" class="btn btn-primary h-auto text-gray-700 w-100 btn-lg">
          Применить
        </button>


        <button @click="reset" class="btn btn-primary h-auto text-gray-700 w-100 btn-lg">
          Отмена
        </button>
      </div>
    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import ApiBidService from "@/js/api/Bid/BidService";
import _ from "lodash";
import { safePropertyChange } from "@app/util/vue-helper";

export default {
  name: "ChangeAgentRateModal",
  components: {Modal},
  props: {
    commission: {
      required: true,
      type: Object,
    },
    bid: {
      required: true,
      type: Object,
    },
  },
  data() {
    return {
      ratePercent: null,
      excessPercent: null,
    }
  },
  methods: {
    show() {
      this.ratePercent = this.commission.agent.reward.customRatePercent || this.commission.agent.reward.percent;
      this.excessPercent = this.commission.agent.reward.customExcessPercent || this.commission.agent.reward.excessPercent;
      this.$refs.changeAgentRateModal.show();
    },
    hide() {
      this.$refs.changeAgentRateModal.hide();
    },
    async apply() {
      ApiBidService.changeAgentRateByBid(
        this.bid.id, {ratePercent: this.ratePercent, excessPercent: this.excessPercent}
      )
        .then(response=>{
          if (!_.isEmpty(response.note?.errors)) {
            safePropertyChange(this.commission, response)
            return this.$loader.hide();
          }

          this.$store.commit('bid/fillCommission', response);
          this.loadOfferPackage();
        })
        .finally(()=>{
          this.$refs.changeAgentRateModal.hide();
        });
    },
    reset() {
      this.ratePercent = this.commission.agent.reward.customRatePercent || this.commission.agent.reward.percent;
      this.excessPercent = this.commission.agent.reward.customExcessPercent || this.commission.agent.reward.excessPercent;
      this.$refs.changeAgentRateModal.hide();
    },
  }
}
</script>

<style lang="scss" scoped>

.reward-block {
  padding: 10px;
  border-radius: 10px;
  background: radial-gradient(100.34% 100.34% at 0% 0%, #FED31B 0%, #F1AF29 100%);
  height: 100%;

  label {
    color: rgb(var(--color-gray-800));
  }

  input {
    &:disabled {
      background-color: rgba(255, 255, 255, 0.6);
      color: rgb(var(--color-gray-800));
      opacity: 1;
      cursor: not-allowed;
    }
  }
}
</style>
