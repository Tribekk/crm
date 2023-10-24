<template>
  <div class="content p-0">
    <div class="page-head-card full-width__outer bg-mint ">
      <div class="full-width__inner">

        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <div class="create-bid-dashboard-card">
              <h1 class="create-bid-dashboard-title">
                Калькулятор ставок
              </h1>
              <div class="create-bid-dashboard-description">
                <p>
                  Расчитай ставки по всем банкам
                </p>
              </div>
            </div>
          </div>
          <img
            src="@/images/illustrations/calculator.png"
            alt=""
            role="presentation"
            class="create-bid-dashboard-image"
          >

        </div>

      </div>
    </div>

    <div class="mt-6">
      <validation-observer
        v-slot="{invalid}"
        ref="calculateForm" tag="div"
      >
        <div class="intro-y box p-6 overflow-hidden">
          <div class="grid grid-cols-12 gap-x-5">
<!--            <div class="col-span-12 md:col-span-4 xl:col-span-3 mt-2">
              <div class="form-group">
                <label>Продукт</label>
                <validation-provider name="bgType" rules="required" v-slot="v">
                  <select
                    v-model="bid.contractType"
                    :class="{_error:v.failed}"
                    id="bgType"
                    class="form-select"
                  >
                    <option disabled>Выбрать пункт</option>
                    <option
                      v-for="type in contractTypeListForContractType"
                      :key="type.id"
                      :value="type.id"
                    >
                      {{ type.title }}
                    </option>
                  </select>
                  <span class="error_text">{{ v.errors[0] }}</span>
                </validation-provider>
              </div>
            </div>-->
            <div class="col-span-12 md:col-span-4 xl:col-span-3 mt-2">
              <div class="form-group">
                <label for="entityInn">Закон исполнения торгов</label>
                <div class="input-group">
                  <validation-provider
                    name="biddingLaw"
                    rules="required"
                    v-slot="v"
                  >
                    <select
                      v-model="bid.biddingLaw"
                      :class="{ _error: v.failed }"
                      id="biddingLaw"
                      class="form-select"
                    >
                      <option disabled>Выбрать пункт</option>
                      <option
                        v-for="type in BiddingLawEnum.array()"
                        :key="type.id"
                        :value="type.title"
                      >
                        {{ type.title }}
                      </option>
                    </select>
                  </validation-provider>
                </div>
              </div>
            </div>

            <div class="col-span-12 md:col-span-4 xl:col-span-3 mt-2">
              <div class="form-group">
                <label>Тип банковской гарантии</label>
                <validation-provider name="bgType" rules="required" v-slot="v">
                  <select
                    v-model="bid.bgType"
                    :class="{_error:v.failed}"
                    id="bgType"
                    class="form-select"
                  >
                    <option disabled>Выбрать пункт</option>
                    <option
                      v-for="type in bgTypeListForContractType"
                      :key="type.id"
                      :value="type.id"
                    >
                      {{ type.name }}
                    </option>
                  </select>
                  <span class="error_text">{{ v.errors[0] }}</span>
                </validation-provider>
              </div>
            </div>
            <div class="col-span-12 md:col-span-4 xl:col-span-3 mt-2">
              <div class="form-group">
                <label>Кол-во дней</label>
                <validation-provider
                  v-slot="v"
                  :rules="{required: true, min_value: 1}"
                  name="period"
                >
                  <input
                    v-model="bid.period"
                    :class="{_error:v.failed}"
                    type="number"
                    class="form-control"
                  >
                  <span class="error_text">{{ v.errors[0] }}</span>
                </validation-provider>
              </div>
            </div>
            <div class="col-span-12 md:col-span-4 xl:col-span-3 mt-2">
              <div class="form-group">
                <label>Сумма, ₽</label>
                <yo-validation
                  v-slot="validation"
                  :rules="{required: true, min_value: 1}"
                >
                  <div class="form-group">
                    <yo-currency-input
                      v-model="bid.sum"
                      :has-errors="validation.hasErrors"
                    />
                  </div>
                </yo-validation>
              </div>
            </div>

            <div v-if="false" class="col-span-12 mt-6 flex gap-4">

              <div class="form-group">
                <validation-provider name="avans" rules="required" v-slot="v">
                  <input
                    v-model="bid.isAvans"
                    id="avans"
                    :class="{ _error: v.failed }"
                    type="checkbox"
                  >
                  <label for="avans">Наличие аванса</label>
                  <span class="error_text">{{ v.errors[0] }}</span>
                </validation-provider>
              </div>

              <div class="form-group">
                <validation-provider
                  name="is_oversupply"
                  rules="required"
                  v-slot="v"
                >
                  <input
                    v-model="bid.isOversupply"
                    id="is_oversupply"
                    :class="{ _error: v.failed }"
                    type="checkbox"
                  >
                  <label for="is_oversupply">Является переобеспечением</label>
                  <div class="error_text">{{ v.errors[0] }}</div>
                </validation-provider>
              </div>

              <div class="form-group">
                <validation-provider
                  name="is_closed"
                  rules="required"
                  v-slot="v"
                >
                  <input
                    v-model="bid.isClosedAuction"
                    id="is_closed"
                    :class="{ _error: v.failed }"
                    type="checkbox"
                  >
                  <label for="is_closed">Закрытый конкурс/аукцион</label>
                  <div class="error_text">{{ v.errors[0] }}</div>
                </validation-provider>
              </div>

              <div class="form-group">
                <validation-provider
                  name="is_closed"
                  rules="required"
                  v-slot="v"
                >
                  <input
                    v-model="bid.isCustomerForm"
                    id="is_closed"
                    :class="{ _error: v.failed }"
                    type="checkbox"
                  >
                  <label for="is_closed">По форме бенефициара</label>
                  <div class="error_text">{{ v.errors[0] }}</div>
                </validation-provider>
              </div>
            </div>

          </div>
          <button
            @click="calculate()" class="btn btn-primary btn-lg mt-2"
            :disabled="invalid"
          >
            Рассчитать
          </button>
        </div>
      </validation-observer>

      <div v-if="hasCalculatedData">

        <template
          v-for="(row, key ) in rows"
        >
          <div :key="key" class="grid grid-cols-12 gap-2 box p-5 mt-6">
            <div class="col-span-6 sm:col-span-3 flex">
              <div class="h-16 flex">
                <template v-if="row.shortLogo">
                  <img :src="pathImage('storage/'+row.shortLogo)" alt="Bank logo">
                </template>
                <template v-else>
                  <bank-full-logo :bank-slug="null" :position="'left'"/>
                </template>
              </div>
              <div class="ml-4">
                <b>{{ row.fullName }}</b>
                <div v-if="row.license" class="font-light text-gray-600">лиц. №{{ row.license }}</div>
                <div v-if="row.rate" class="font-light text-gray-600">{{ row.rate }}</div>
              </div>
            </div>

            <div class="col-span-6 sm:col-span-3">
              <div class="font-light text-gray-600">Условия для агентов</div>
              <div class="btn btn-primary w-max py-1" v-if="rateMinMaxEqualsOrMaxEmpty(row.agentRateMin, row.agentRateMax)">
                {{ row.agentRateMin }}%
              </div>
              <div class="btn btn-primary w-max py-1" v-else>
                {{ row.agentRateMin }}-{{ row.agentRateMax }}%
              </div>
              <div v-if="row.agentExcess">
                <span class="text-slate-600 text-sm">Превышение от стандартного тарифа:</span> {{ row.agentExcess }}%
              </div>
            </div>

            <div class="col-span-6 sm:col-span-3">
              <div class="font-light text-gray-600">
                Ставка
              </div>
              <div class="font-bold text-lg">
                {{ row.tariffValue }}
                <span class="font-light text-sm text-gray-500">
                  {{ getTariffTypeTitle(row.tariffType) }}
                </span>
              </div>
            </div>

            <div class="text-center nowrap">
              <div class="font-light text-gray-600">
                Комиссия
              </div>
              <span class="font-bold text-lg nowrap">
                {{ row.finalCommission | priceFilter }}
              </span>
              ₽
            </div>

            <div class="col-span-6 sm:col-span-3">
              {{ row.comment }}
            </div>
          </div>
        </template>
        <div class="text-center mt-4 mb-6">
          Нашли не соответствие?
          <button
            @click="openFeedback"
            class="btn btn-primary btn-sm ml-2"
          >
            Сообщить
          </button>
        </div>
      </div>

      <feedback-modal
        ref="feedbackModal"
        type="calculator"
      />
    </div>
  </div>
</template>

<script>
import { ValidationProvider, ValidationObserver } from "vee-validate";
import { extend, localize } from "vee-validate";
import ru_not from "@app/util/validate/messages-empty.json";
import { min_value, required } from "vee-validate/dist/rules";
import { BgTypesEnum } from "@/js/api/Enums/BgTypesEnum";
import BankFullLogo from "@app/components/svg/banks/BankFullLogo.vue";
import ApiCalculatorService from "@/js/api/CalculatorService";
import { BiddingLawEnum, BidTypeEnum, ContractTypeEnum, TariffTypeEnum } from "@/js/api/Enums/EnumList";
import { priceFilter } from "@app/util/filters";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import YoCurrencyInput from "@app/components/_ui/YoCurrencyInput.vue";
import FeedbackModal from "@app/components/Business/Modals/FeedbackModal/FeedbackModal.vue";

localize("ru_not", ru_not);
extend("required", required);
extend("min_value", min_value);

export default {
  name: "Index",
  components: {
    FeedbackModal,
    YoCurrencyInput, YoValidation,
    BankFullLogo,
    ValidationProvider,
    ValidationObserver,
  },
  filters: {
    priceFilter,
  },
  data() {
    return {
      BiddingLawEnum,
      bid: {
        contractType: 0,
        period: 365,
        sum: 1000000,
        biddingLaw: null,
        bgType: null,
        isAvans: false,
        isOversupply: false,
        isCustomerForm: false,
        isClosedAuction: false,
      },
      rows: [],
    }
  },
  computed: {

    /** Получить список типов БГ для текущего типа контракта */
    bgTypeListForContractType() {
      return Object.values(BgTypesEnum).filter(type => {
        return (
          type.contract_types.indexOf(parseInt(this.bid.contractType)) !== -1
        );
      });
    },

    /** Получить список типов БГ для текущего типа контракта */
    contractTypeListForContractType() {
      return ContractTypeEnum.array();
    },

    hasCalculatedData() {
      return this.rows.length > 0;
    },

  },

  created() {
    this.bid.biddingLaw = BiddingLawEnum.FZ_44.getId();
    this.bid.bgType = BidTypeEnum.CONTRACT.getId();
  },

  methods: {

    pathImage(file) {
      return this.$server.apiUrl(file);
    },

    async calculate() {
      this.$loader.show();
      try {
        this.rows = await ApiCalculatorService.calc(this.bid);
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },

    getTariffTypeTitle(type) {
      return TariffTypeEnum.from(type).title
    },
    openFeedback() {
      this.$refs.feedbackModal.show();
    },
    rateMinMaxEqualsOrMaxEmpty(minRate, maxRate) {
      if (!(typeof maxRate === 'number')) {
        return true
      }
      return minRate === maxRate
    }
  },

}
</script>

<style lang="scss" scoped>
.create-bid-dashboard {
  position: relative;
  padding-bottom: 32px;
}

.create-bid-dashboard-content {
  position: relative;
  z-index: 1;
  width: 550px;
}

@media (min-width: 736px) and (max-width: 1359.98px) {
  .create-bid-dashboard-content {
    width: 415px;
  }
}

.create-bid-dashboard-card {
  margin-top: 4px;
  margin-bottom: 24px;
  display: flex;
  flex-direction: column;
}

@media (max-width: 735.98px) {
  .create-bid-dashboard-content {
    width: 100%;
  }
}

.create-bid-dashboard-link {
  display: inline-flex;
  align-items: center;
  padding: 0px;
  cursor: pointer;
  outline: none;
  text-decoration: none;
  color: rgb(38, 38, 38);
  background-color: transparent;
  max-width: 100%;
  margin: 16px 16px 8px 0px;

  &__title {
    text-align: left;
    font-weight: 400;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
    color: rgb(38, 38, 38);
    margin: 0px;
    padding: 0px;
    color: rgb(38, 38, 38);
  }

  &__back {
    text-decoration: none;
    display: inline-block;
    position: relative;
    overflow: hidden;
    box-sizing: content-box;
    vertical-align: text-top;
    flex: 0 0 auto;
    width: 20px;
    height: 20px;
    margin-right: 8px;
  }
}

.create-bid-dashboard-title {
  text-align: left;
  margin: 0px;
  padding: 0px;
  font-weight: 600;
  color: rgb(38, 38, 38);
  font-size: 34px;
  line-height: 40px;
  letter-spacing: -0.3px;
}

.create-bid-dashboard-description {
  margin-top: 12px;
}

.create-bid-dashboard-image {
  position: absolute;
  bottom: 0px;
  right: 0px;
  max-height: 280px;
  height: 100%;
  transform: translateX(calc(60% - 150px));
}

@media (max-width: 735.98px) {
  .create-bid-dashboard-image {
    display: none;
  }
}


@media (min-width: 736px) and (max-width: 1359.98px) {

  .create-bid-dashboard-image {
    height: 95%;
    transform: translateX(50%);
  }
}
</style>
