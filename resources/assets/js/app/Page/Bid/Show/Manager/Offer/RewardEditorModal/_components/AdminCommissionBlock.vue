<template>
  <div>
    <div class="reward-block">
      <div class="grid grid-cols-12 gap-4 items-end">
        <div class="col-span-6 sm:col-span-4">
          <div class="form-group">
            <label for="nettoBankCommission">Нетто банка</label>
            <currency-input
              :value="commission.yofin.nettoBankCommission"
              disabled
              type="text"
              id="nettoBankCommission"
              class="form-control"
            />
          </div>
        </div>
        <div class="col-span-6 sm:col-span-4">
          <div class="form-group">
            <label for="nettoBankCommission">Брутто банка</label>
            <currency-input
              :value="commission.agent.basicCommission"
              disabled
              type="text"
              id="nettoBankCommission"
              class="form-control"
            />
          </div>
        </div>
        <div class="col-span-6 sm:col-span-4">
          <div class="form-group">
            <label>КВ, %</label>
            <currency-input
              :value="commission.yofin.reward.percent"
              disabled
              type="text"
              class="form-control"
            />
          </div>
        </div>
        <div class="col-span-6 sm:col-span-4">
          <div class="form-group">
            <label>КВ, ₽</label>
            <currency-input
              :value="commission.yofin.reward.basicValue"
              disabled
              type="text"
              class="form-control"
            />
          </div>
        </div>
        <div class="col-span-6 sm:col-span-4">
          <div class="form-group">
            <label>КВ прев, ₽</label>
            <currency-input
              :value="commission.yofin.reward.excess"
              disabled
              type="text"
              class="form-control"
            />
          </div>
        </div>
        <div class="col-span-6 sm:col-span-4">
          <div class="form-group">
            <label>Итоговое КВ, ₽</label>
            <currency-input
              :value="commission.yofin.reward.finalReward"
              disabled
              type="text"
              class="form-control"
            />
          </div>
        </div>
        <div class="col-span-6 sm:col-span-4">
          <div class="form-group">
            <label>Доход YoFin</label>
            <currency-input
              :value="commission.yofin.yofinProfit"
              disabled
              type="text"
              class="form-control"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { TariffTypeEnum } from "@/js/api/Enums/EnumList";

export default {
  name: "AdminCommissionBlock",
  props: {
    bid: {
      required: true,
      type: Object,
    },
    commission: {
      required: true,
      type: Object,
    },
    isEditable: {
      required: true,
      type: Boolean,
    },
  },

  computed: {
    tariffTypeLabel() {
      return TariffTypeEnum.from(this.commission.tariff.type || 'PPY').getTitle();
    },
    tariffValue() {
      return this.commission.tariff.value;
    },
  },

  data() {
    return {
      TariffTypeEnum,
    }
  },

}
</script>

<style lang="scss" scoped>

.reward-block {
  padding: 10px;
  border-radius: 10px;
  background: radial-gradient(100.34% 100.34% at 0% 0%, #FED31B 0%, #F1AF29 100%);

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
