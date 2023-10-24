<template>
  <div>
    <div class="row">
      <div class="col-12 col-md-6 mb-6">
        <div class="form-group">
          <label>Выбрать заказчика</label>

          <multi-select
            v-model="selectedCustomerValue"
            :options="[{title:'Выбрать всех', items:customersList}]"
            group-values="items"
            group-label="title"
            :group-select="true"
            @input="changeCustomer"
            :multiple="true"
            track-by="inn"
            label="fullName"
            placeholder="Выберите заказчика"
            :selectLabel="'Выбрать'"
            :selectGroupLabel="'Выбрать всех'"
            :selectedLabel="'Выбран'"
            :deselectLabel="'Удалить'"
            :deselectGroupLabel="'Отмена'"
            open-direction="bottom"
            :clear-on-select="false"
            :close-on-select="false"
            :preselect-first="false"
          >
            <template slot="option" slot-scope="props">
              <div class="option__desc" v-if="props.option.$groupLabel">
                <span class="option__title">Выбрать всех</span>
              </div>
              <div class="option__desc" v-else>
                <span class="option__title">{{ props.option.fullName }}</span>
              </div>
            </template>
            <template slot="selection" slot-scope="{ values, isOpen }">
              <div>
                <span  v-if="values.length && !isOpen" class="multiselect__single" >{{ values.length }} выбрано</span>
              </div>
            </template>
          </multi-select>
        </div>
      </div>
    </div>
    <div v-for="(customer, id) in selectedCustomerValue" :key="`customer${id}`" class="row mb-6">
      <div class="col-12 col-md-6">
        <div class="form-group">
          <label>Бенефициар:</label>
          <div class="customer-name">
            {{ customer.fullName }}
          </div>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="form-group">
          <label>Требуемая сумма, ₽</label>
          <validation-provider :name="`customer.${id}.execSum`" rules="required" v-slot="v">
            <currency-input
              v-model="customer.execSum"
              :class="{_error:v.failed}"
              type="text"
              pattern="\d*"
              placeholder="Наименование заказчика"
              class="form-control"
            />
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="form-group">
          <label>Дата окончания</label>
          <validation-provider :name="`customers.${id}.dateFinish`" rules="required" v-slot="v">
            <yo-date-picker
              v-model="customer.dateFinish"
              @change="changeDateFinish($event, customer)"
              :customClass="{_error:v.failed}"
              format="DD.MM.YYYY"
              name="dateFinish"
              placeholder="дд.мм.гггг"
              :minDate="minDate"
            />
            <span class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import { extend, localize } from 'vee-validate';
import { ValidationProvider } from 'vee-validate';
import { required } from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import { format } from "date-fns";
import YoDatePicker from "@app/components/_ui/YoDatePicker.vue";
import { textOrNumber } from '@app/util/AdaptiveInputType.vue';
import typesBg from '../mixins/bg-types';
import MultiSelect from "vue-multiselect";

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: 'MultipleCustomer',
  components: {YoDatePicker, ValidationProvider, MultiSelect},
  mixins: [typesBg],
  props: {
    bid: {
      type: Object,
    },
    customersList: {
      type: Array
    }
  },
  data() {
    return {
      minDate: null,
      selectedCustomerValue: [],
      money: {
        decimal: ',',
        thousands: ' ',
        precision: 2,
        masked: false
      }
    };
  },
  created() {
    this.defineInitialCustomerValue();
    this.minDate = format(new Date(), 'yyyy-MM-dd');
  },
  computed: {
    textOrNumber,
  },
  methods: {
    /**
     *  После загрузки данных о закупке.
     *  Записываем данные о первом заказчике
     */
    defineInitialCustomerValue() {
      this.selectedCustomerValue = [this.customersList[0]];
    },
    /** Смена заказчика через select */
    changeCustomer() {
      this.bid.customers = [];
      this.selectedCustomerValue.forEach((item) => {
        this.bid.customers.push(item);
      });
    },
    changeDateFinish(val, targetCustomer) {
      this.selectedCustomerValue.forEach((item) => {
        if (!item.dateFinish) {
          item.dateFinish = val
        }
      });
      // ищем в заказчиках нужного и выставляем ему дату
      let customerIndex = this.bid.customers.findIndex(customer => {
        return customer.inn === targetCustomer.inn
      })
      this.bid.customers[customerIndex].dateFinish = val
    }
  },
};
</script>
<style>
</style>
