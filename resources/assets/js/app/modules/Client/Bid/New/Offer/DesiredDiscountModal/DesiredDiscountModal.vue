<template>
  <modal ref="desiredDiscountModal">
    <template v-slot:title>
      Запрос скидки
    </template>
    <template v-slot:body>
      <div class="row">
        <div class="col-6">
          <div class="form-group">
            <label>Итоговая комиссия, ₽</label>
            <yo-currency-input
              :value="finalCommission"
              :disabled="true"
              :loading="isCalculating"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="form-group">
            <label>Желаемая скидка, ₽</label>
            <validation-observer ref="validationObserver">
              <yo-validation v-slot="validation" name="desired-discount">
                <div class="form-group">
                  <yo-currency-input
                    v-model="desiredDiscount"
                    @input="desiredDiscountInput"
                    :has-errors="validation.hasErrors"
                    name="desired-discount"
                  />
                </div>
              </yo-validation>
            </validation-observer>
          </div>
        </div>
      </div>
    </template>
    <template v-slot:footer>
      <yo-button
        @click="requestDiscount"
        :disabled="requestButtonDisabled"
        class-list="btn-primary"
      >
        Запросить
      </yo-button>
      <yo-button
        @click="decline"
      >
        Отмена
      </yo-button>
    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import {localeSum} from "@app/util/helper";
import YoButton from "@app/components/_ui/YoButton.vue";
import ApiDesiredDiscountService from "@/js/api/Bid/DesiredDiscountService";
import {mapGetters, mapActions} from "vuex";
import _ from 'lodash';
import YoCurrencyInput from "@app/components/_ui/YoCurrencyInput.vue";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import {ValidationObserver} from "vee-validate";

export default {
  name: "DesiredDiscountModal",
  components: {YoValidation, YoCurrencyInput, YoButton, Modal, ValidationObserver},
  filters: {
    localeSum,
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      commission: 'bid/commission',
    }),
    requestButtonDisabled() {
      if (this.isCalculating) {
        return true;
      }
      if (this.finalCommission === this.commission.finalCommission) {
        return true;
      }
      return this.hasErrors;
    },
    errors() {
      const errors = {};
      if (this.finalCommission < 0) {
        errors['desired-discount'] = ['Недопустимый размер скидки'];
      }
      return errors;
    },
    hasErrors() {
      return !_.isEmpty(this.errors);
    },
  },
  data() {
    return {
      // Желаемая скидка в рублях
      desiredDiscount: 0,
      finalCommission: 0,
      debounceCalculate: null,
      isCalculating: false,
    }
  },
  created() {
    this.debounceCalculate = _.debounce(this.calculate, 800, {trailing: true});
  },
  methods: {

    ...mapActions({loadCommission: 'bid/loadCommission'}),

    show() {
      this.$refs.desiredDiscountModal.show();
    },

    decline() {
      this.$refs.desiredDiscountModal.hide();
    },

    desiredDiscountInput() {
      this.isCalculating = true;
      this.debounceCalculate();
    },

    calculate() {
      return ApiDesiredDiscountService.calculateDesiredCommission(this.bid.id, this.desiredDiscount)
        .then(response => {
          this.finalCommission = response.desiredCommission;
          this.$refs.validationObserver.setErrors(this.errors);
        })
        .finally(() => this.isCalculating = false);
    },

    requestDiscount() {
      this.$loader.show();
      const parameters = {desiredDiscount: this.desiredDiscount, desiredCommission: this.finalCommission};
      return ApiDesiredDiscountService.requestDesiredDiscount(this.bid.id, parameters)
        .then(async () => {
          this.$toast.success('Успешно');
          await this.loadCommission(this.bid.id);
          this.$refs.desiredDiscountModal.hide();
        })
        .catch(error => {
          console.error(error);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide());
    },

  },

  watch: {
    'commission.finalCommission': {
      immediate: true,
      handler(value) {
        this.finalCommission = value;
      },
    },
    'commission.discountSum': {
      immediate: true,
      handler(value) {
        this.desiredDiscount = value;
      },
    },
  }

}
</script>

<style scoped>

</style>
