<template>
  <div class="yocoin-block">
    <div class="yocoin-balance">
      <div class="balance-title">
        YoCoin
      </div>
      <div class="balance-value">
        <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
          <g transform="translate(0,-1020.3622)">
            <path
              d="m 18.806641,1023.3778 c -0.129887,0 -0.25387,0.055 -0.345703,0.1465 l -4.486329,4.4844 c -1.079458,-1.5963 -2.907243,-2.6465 -4.974609,-2.6465 -3.307786,0 -6,2.6922 -6,6 0,1.7707 0.775628,3.3597 2,4.459 l 0,10.541 c 0,1.0994 0.900642,2 2,2 l 19,0 c 1.099357,0 2,-0.9006 2,-2 l 0,-4.5 0,-2 0,-6.5 c 0,-1.0993 -0.900643,-2 -2,-2 l -2.923828,-5.5156 c -0.088,-0.1659 -0.261487,-0.2685 -0.449219,-0.2656 -0.07909,0 -0.156739,0.021 -0.226562,0.058 l -0.730469,0.3868 -2.501953,-2.502 c -0.09566,-0.096 -0.226027,-0.1486 -0.361328,-0.1465 z m 0.0078,1.2071 1.931641,1.9316 -5.986328,3.1758 c -0.07688,-0.2648 -0.172099,-0.5212 -0.283204,-0.7696 z M 9,1026.3622 c 2.767346,0 5,2.2327 5,5 0,2.7674 -2.232654,5 -5,5 -2.767346,0 -5,-2.2326 -5,-5 0,-2.7673 2.232654,-5 5,-5 z m 13.427734,0.3945 2.441407,4.6055 -9.869141,0 c 0,-0.2183 -0.01426,-0.4341 -0.03711,-0.6465 z m -15.917968,1.002 1.873046,4.4277 -1.77539,0 0,1.0996 1.77539,0 0,1.8809 1.189454,0 0,-1.8809 1.818359,0 0.002,-1.0996 -1.820312,0 1.917968,-4.4277 -1.21875,0 -1.269531,3.1211 -1.273437,-3.1211 z m 8.398437,4.6035 11.091797,0 c 0.562661,0 1,0.4374 1,1 l 0,4 -1.5,0 -1,0 -3,0 c -1.376355,0 -2.5,1.1237 -2.5,2.5 0,1.3764 1.123645,2.5 2.5,2.5 l 3,0 1,0 1.5,0 0,4 c 0,0.5627 -0.437339,1 -1,1 l -19,0 c -0.562661,0 -1,-0.4373 -1,-1 l 0,-9.8125 c 0.883751,0.5131 1.906823,0.8125 3,0.8125 2.966128,0 5.429362,-2.1677 5.908203,-5 z m 0.0918,1 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 0,2 0,1 1,0 0,-1 z m -18,2 0,1 1,0 0,-1 z m 14.5,1 3,0 1,0 1.5,0 0,1.5 0,1.5 -1.5,0 -1,0 -3,0 c -0.839655,0 -1.5,-0.6603 -1.5,-1.5 0,-0.8396 0.660345,-1.5 1.5,-1.5 z m -14.5,1 0,1 1,0 0,-1 z m 14,0 0,1 1,0 0,-1 z m -14,2 0,1 1,0 0,-1 z m 0,2 0,1 1,0 0,-1 z m 18,0 0,1 1,0 0,-1 z m -18,2 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z m 2,0 0,1 1,0 0,-1 z"/>
          </g>
        </svg>
        {{ wallet.balance | priceFormat }} Y
      </div>
    </div>

    <div class="yocoin-refill">
      <div class="refill-title">
        <div class="refill-sum">
          {{ wallet.cashback | priceFormat }} Y
        </div>
        Cash-back составит
      </div>
      <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
        <g transform="translate(0,-1020.3622)">
          <path
            d="m 6,1025.3622 c -1.099357,0 -2,0.9007 -2,2 l 0,7 c 0,1.0994 0.900643,2 2,2 l 4,0 0,12 12,0 0,-12 4,0 c 1.099357,0 2,-0.9006 2,-2 l 0,-7 c 0,-1.0993 -0.900643,-2 -2,-2 z m 0,1 20,0 c 0.562661,0 1,0.4374 1,1 l 0,7 c 0,0.5627 -0.437339,1 -1,1 l -4,0 0,-3 2,0 c 0.545229,0 1,-0.4527 1,-0.998 l 0,-1.002 c 0,-0.5453 -0.45465,-1 -1,-1 l -16,0 c -0.54535,0 -1,0.4547 -1,1 l 0,1.002 c 0,0.5453 0.454771,0.998 1,0.998 l 2,0 0,3 -4,0 c -0.56266,0 -1,-0.4373 -1,-1 l 0,-7 c 0,-0.5626 0.43734,-1 1,-1 z m 2,4 2,0 0,1 -2,0 z m 3,0 1,0 0,13.9414 0.398438,0.082 c 0.789632,0.1616 1.406641,0.7815 1.566406,1.5782 l 0.08008,0.4004 3.912109,0 0.08203,-0.4004 c 0.160814,-0.7935 0.773982,-1.4116 1.560547,-1.5743 l 0.398438,-0.08 0,-0.4082 c 0.0013,-2.0312 7.81e-4,-4.2796 0,-6.5274 l 0.002,-0.01 c 0,0 -0.0019,-0.01 -0.002,-0.01 -7.89e-4,-2.4079 -0.0012,-4.7871 0.002,-6.9922 l 1,0 0,17 -10,0 z m 2,0 6,0 c -0.002,1.3791 -4.9e-5,2.883 0,4.373 -0.733968,-0.8438 -1.800455,-1.3886 -3,-1.3886 -1.200084,0 -2.266012,0.5461 -3,1.3906 z m 9,0 2,0 0,1 -2,0 z m -6,3.9844 c 1.658138,0 2.992663,1.3391 2.998047,3.0078 l 0,0.02 c -0.0054,1.6686 -1.339919,3.0059 -2.998047,3.0059 -1.661489,0 -3,-1.3423 -3,-3.0156 0,-1.6734 1.338511,-3.0176 3,-3.0176 z m -2.080078,1.5078 0,0.7578 1.83789,0.748 -1.83789,0.75 -0.002,0.7598 2.609375,-1.1035 0,1.0039 0.6875,0 0,-1.0039 1.066406,0 0,-0.7832 -1.066406,0 0,-1.0293 -0.6875,0 0,1.0293 z M 13,1039.9892 c 0.733988,0.8439 1.799916,1.3906 3,1.3906 1.1991,0 2.264096,-0.5459 2.998047,-1.3887 3.15e-4,1.2285 6.36e-4,2.4992 0,3.6406 -0.81426,0.3068 -1.42362,0.9187 -1.726563,1.7364 l -2.539062,0 C 14.429866,1044.5448 13.817777,1043.9308 13,1043.6239 Z"
          />
        </g>
      </svg>
    </div>

    <div class="yocoin-withdrawal">
      <div v-if="isYoCoinUsed" class="withdrawal-title">
        Вы использовали {{ usedYoCoins | priceFormat }} коинов в качестве скидки
      </div>
      <div v-else-if="!isAviableYoCoinUsed" class="withdrawal-title">
        В заявке установлен минимальный тариф банка, применение YFC не доступно
      </div>
      <div v-else class="withdrawal-title">
        Вы сейчас можете использовать {{ wallet.maxWithdrawal | priceFormat}} коинов в качестве скидки
      </div>
      <div class="withdrawal-discount">
        <input
          v-model="usedYoCoins"
          @input="onChangeYoCoin"
          :disabled="!isEditable || isYoCoinUsed || !isAviableYoCoinUsed"
          :max="wallet.maxWithdrawal"
          class="withdrawal-discount_input form-control"
          type="number"
          min="0"
        />
        <template v-if="isEditable && isAviableYoCoinUsed">
          <button
            v-if="!isYoCoinUsed"
            @click="spend"
            class="btn btn-primary h-auto ml-2 text-gray-700 w-100 btn-lg"
          >
            Списать
          </button>
          <button
            v-else
            @click="refund"
            class="btn btn-primary h-auto ml-2 ">
            Отменить
          </button>
        </template>
      </div>
    </div>
  </div>
</template>

<script>
import { priceFilter } from "@app/util/filters";
import { TariffTypeEnum } from "@/js/api/Enums/EnumList";

export default {
  name: "YoCoinBlock",
  props: {
    bid: {
      required: true,
      type: Object,
    },
    commission: {
      required: true,
      type: Object,
    },
    wallet: {
      required: true,
      type: Object,
    },
    isEditable: {
      required: true,
      type: Boolean,
    },
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
  },
  computed: {
    /** Применена ли скидка в YoCoin */
    isYoCoinUsed() {
      return this.wallet.frozen > 0;
    },
    isAviableYoCoinUsed() {
      return !!this.commission.agent.tariff.type && this.commission.agent.tariff.type !== TariffTypeEnum.MIN.getId();
    },
  },
  data() {
    return {
      usedYoCoins: 0,
    }
  },
  methods: {
    async onChangeYoCoin() {
      this.usedYoCoins = Math.round(this.usedYoCoins);
      if (this.usedYoCoins > this.wallet.maxWithdrawal) {
        this.usedYoCoins = this.wallet.maxWithdrawal;
      } else if (this.usedYoCoins < 0) {
        this.usedYoCoins = 0;
      }
    },
    spend() {
      this.$emit('spend', this.usedYoCoins);
    },
    refund() {
      this.$emit('refund', this.usedYoCoins);
    }
  },
  watch: {
    'wallet.frozen': {
      immediate: true,
      handler() {
        this.usedYoCoins = this.wallet.frozen;
      }
    }
  },
}
</script>

<style lang="scss" scoped>

.yocoin-block {
  padding: 10px;
  border-radius: 10px;
  background: radial-gradient(50% 50% at 50% 50%, #66717E 0%, #07070A 100%);
  color: white;
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: space-between;

  .yocoin-balance {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;

    .balance-title {
      font-size: 22px;
      font-weight: 500;
    }

    .balance-value {
      font-size: 18px;
      font-weight: 500;
      display: flex;
      align-items: center;

      svg {
        height: 30px;
        width: 30px;
        margin-right: 8px;
        fill: white;
      }
    }
  }

  .yocoin-refill {
    display: flex;
    padding: 10px;
    justify-content: space-between;
    background: radial-gradient(50% 50% at 50% 50%, #656d75 0%, #404145 100%);
    margin-top: 10px;
    margin-bottom: 10px;
    border-radius: 10px;
    align-items: center;

    svg {
      height: 40px;
      width: 40px;
      fill: white;
    }

    .refill-title {
      display: flex;
      flex-direction: column;
      font-size: 12px;

      .refill-sum {
        font-size: 20px;
        line-height: 20px;
        font-weight: 700;
      }

    }
  }

  .yocoin-withdrawal {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
    gap: 20px;

    .withdrawal-title {
      font-size: 12px;
      line-height: 18px;
    }

    .withdrawal-discount {
      font-size: 16px;
      line-height: 18px;
      display: flex;
      color: rgb(var(--color-gray-800));
    }
  }

}

</style>
