<template>
  <div>
    <h2 class="font-medium text-2xl mt-6">
      Данные бенефициара
    </h2>
    <div class="grid grid-cols-12 gap-x-5 mt-5">
      <div
        v-if="!purchaseNotFound"
        class="col-span-12 mt-2 mb-6 form-group"
      >
        <label>
          Наименование
        </label>
        <div>
          {{ bid.customer.fullName }}
        </div>
      </div>

      <div v-if="purchaseNotFound" class="col-span-12 md:col-span-4 lg:col-span-3 mt-2">
        <div class="form-group">
          <label for="customerInn">ИНН</label>
          <validation-provider name="customer.inn" rules="required" v-slot="v">
            <div class="input-group">
              <input
                v-model="bid.customer.inn"
                @change="customerInnChange"
                :disabled="customerLoading"
                name="inn"
                pattern="\d*"
                type="number"
                class="form-control"
                id="customerInn"
                placeholder="ИНН заказчика"
                :class="{_error:v.failed}"
              >
              <loader v-if="customerLoading" background="true" height="30" width="30"/>
              <svg-accept v-if="customerLoaded" class="success_text input-group_icon"/>
              <span class="error_text">{{ v.errors[0] }}</span>
            </div>
          </validation-provider>
        </div>
      </div>
      <div v-if="purchaseNotFound" class="col-span-12 md:col-span-4 xl:col-span-3 mt-2">
        <div class="form-group">
          <label>Начальная цена контракта, ₽</label>
          <validation-provider name="customer.startPrice" rules="required" v-slot="v">
            <currency-input
              v-model="bid.customer.startPrice"
              :class="{_error:v.failed}"
              pattern="\d*"
              type="text"
              class="form-control"
            />
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
      </div>
      <div
        v-if="bid.bgType !== bgTypes.TENDER.id"
        class="col-span-12 md:col-span-4 xl:col-span-3 mt-2"
      >
        <div class="form-group">
          <label>Предложенная цена контракта, ₽</label>
          <validation-provider name="customer.finalPrice" rules="required|min_value:1" v-slot="v">
            <currency-input
              v-model="bid.customer.finalPrice"
              :class="{_error:v.failed}"
              pattern="\d*"
              type="text"
              :disabled="finalPriceInputDisabled"
              class="form-control"
            />
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
          <yo-checkbox
            v-if="purchaseNotFound"
            v-model="auctionNotHeld"
            @input="auctionHoldStateChange"
            class="auction-not-held-control"
            label="Торги еще не проведены"
          />
        </div>
      </div>
      <div class="col-span-12 md:col-span-4 xl:col-span-3 mt-2">
        <div class="form-group">
          <label>Требуемая сумма, ₽</label>
          <validation-provider name="execSum"
                               :rules="{required: true, min_value:10, exec_sum_max_value: bid.bgType !== bgTypes.TENDER.id ? bid.customer.finalPrice : false}"
                               v-slot="v">
            <currency-input
              v-model="bid.customer.execSum"
              :class="{_error:v.failed}"
              pattern="\d*"
              type="text"
              class="form-control"
            />
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
      </div>
      <div class="col-span-12 md:col-span-4 xl:col-span-3 mt-2">
        <div class="form-group">
          <label>Дата окончания</label>
          <validation-provider name="dateFinish" rules="required" v-slot="v">
            <yo-date-picker
              v-model="bid.dateFinish"
              format="DD.MM.YYYY"
              name="dateFinish"
              placeholder="дд.мм.гггг"
              :minDate="minDate"
              :customClass="{_error:v.failed}"
            />
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import { format } from 'date-fns'
import { BgTypesEnum } from '@/js/api/Enums/BgTypesEnum';
import { extend, localize } from 'vee-validate';
import { ValidationProvider } from 'vee-validate';
import { required, min_value } from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
import { textOrNumber } from '@app/util/AdaptiveInputType';
import typesBg from '../mixins/bg-types';
import { mapState } from 'vuex';
import ApiEntityService from "@/js/api/EntityService";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import SvgAccept from "@app/components/svg/SvgAccept.vue";
import YoCheckbox from "@app/components/_ui/YoCheckbox.vue";

localize('ru_not', ru_not);
extend('required', required);
extend('min_value', min_value);
extend('exec_sum_max_value', {
  validate: (value, finalPrice) => {
    return value <= finalPrice
  },
  message: 'Требуемая сумма не может быть больше цены контракта'
});

export default {
  name: 'SingleCustomer',
  components: {YoCheckbox, SvgAccept, Loader, YoDatePicker, ValidationProvider},
  mixins: [typesBg],
  props: {
    bid: {
      type: Object,
    },
    purchaseNotFound: {
      required: true
    },
  },
  data() {
    return {
      minDate: null,
      customerLoading: false,
      customerLoaded: false,
      auctionNotHeld: false, //  Торги еще не были проведены
    };
  },
  created() {
    this.minDate = format(new Date(), 'yyyy-MM-dd');
    this.$set(this.bid.customer, 'finalPrice', this.bid.customer.finalPrice || 0);
    this.$set(this.bid.customer, 'startPrice', this.bid.customer.startPrice || 0);
  },
  computed: {
    ...mapState(['purchaseData']),

    finalPriceInputDisabled() {
      return this.auctionNotHeld;
    },

    textOrNumber,
    bgTypes() {
      return BgTypesEnum
    },
  },

  methods: {
    /**
     * Загрузка данные заявителя по ИНН
     */
    async customerInnChange() {
      this.customerLoaded = false;
      this.customerLoading = true;
      ApiEntityService.getEntityShortInfo(this.bid.customer.inn)
        .then(result => {
          this.bid.customer = result
          this.$emit('fetched', {customerLoaded: true});
          this.customerLoaded = true;
        })
        .catch(() => {
          this.$emit('fetched', {customerLoaded: false});
        })
        .finally(() => {
          this.customerLoading = false;
        })
    },

    auctionHoldStateChange(auctionNotHeld) {
      if (auctionNotHeld) {
        this.bid.customer.finalPrice = parseFloat(this.bid.customer.startPrice);
      }
    },

  },

  watch: {
    'bid.customer.startPrice': {
      handler(value) {
        if (this.auctionNotHeld) {
          this.bid.customer.finalPrice = value;
        }
      },
      immediate: true
    },
  },

};
</script>
<style lang="scss" scoped>
::v-deep .auction-not-held-control {
  display: flex;
  align-items: center;
  margin-top: .5em;

  label {
    margin-bottom: 0;
  }
}
</style>
