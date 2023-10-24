<template>
  <div>
    <h2 class="font-medium text-2xl mt-6">
      Данные бенефициара
    </h2>
    <div class="grid grid-cols-12 gap-x-5 mt-5">
      <div class="col-span-12 md:col-span-4 lg:col-span-3 mt-2">
        <div class="form-group">
          <label for="customerInn">ИНН</label>
          <validation-provider name="customer.inn" :rules="`required|is_not:${bid.entity_inn}`" v-slot="v">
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
            </div>
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
      </div>
      <div class="col-span-12 md:col-span-4 lg:col-span-3 mt-2">
        <div class="form-group">
          <label for="customerFullName">Наименование</label>
          <validation-provider name="customer.fullName" rules="required" v-slot="v">
            <input
              v-model="bid.customer.fullName"
              name="inn"
              type="text"
              id="customerFullName"
              class="form-control"
              placeholder="Наименование заказчика"
              :class="{_error:v.failed}"
            >
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
      </div>
      <div class="col-span-12 md:col-span-4 lg:col-span-3 mt-2">
        <div class="form-group">
          <label>Требуемая сумма, ₽</label>
          <validation-provider name="execSum" rules="required|min_value:10" v-slot="v">
            <currency-input
              v-model="bid.customer.execSum"
              :class="{_error:v.failed}"
              type="text"
              pattern="\d*"
              class="form-control"
            />
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
      </div>
      <div class="col-span-12 md:col-span-4 lg:col-span-3 mt-2">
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
import { ContractTypesEnum } from "@/js/api/Enums/ContractTypesEnum";
import SvgAccept from "@app/components/svg/SvgAccept.vue";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import ApiEntityService from "@/js/api/EntityService";
import typesBg from '../mixins/bg-types';

localize('ru_not', ru_not);
extend('required', required);
extend('min_value', min_value);
extend('is_not', (value, args) => {
  if (args[0] === 'undefined') {
    return true
  }
  return args[0] === value ? 'Инн совпадать не должны' : true;
});
export default {
  name: 'SearchCustomer',
  components: {Loader, SvgAccept, YoDatePicker, ValidationProvider},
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
      ContractTypesEnum,
      customerLoading: false,
      customerLoaded: false,
    };
  },
  created() {
    this.minDate = format(new Date(), 'yyyy-MM-dd');
  },
  computed: {
    bgTypes() {
      return BgTypesEnum
    }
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
          this.bid.customer = result;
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
  },
  watch: {
    'bid.bgType'() {
      if (this.$store.state.purchaseData.customers.length > 0) {
        if (this.bid.bgType === BgTypesEnum.TENDER.id) {
          this.bid.customer.execSum = this.$store.state.purchaseData.customers[0].partSum;
        } else {
          this.bid.customer.execSum = this.$store.state.purchaseData.customers[0].execSum;
        }
      }
    },
  }
};
</script>
<style>
.customer-name {
  font-size: 14px;
  display: flex;
  align-items: center;
}

.create-section-title {
  margin-bottom: 20px;
  color: var(--color-gray-600);
  font-weight: 400;
  font-size: 20px;
}
</style>
