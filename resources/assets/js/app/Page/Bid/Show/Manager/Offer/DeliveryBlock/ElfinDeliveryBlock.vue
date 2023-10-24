<template>
  <div class="mt-6 box" v-if="deliveryDataLoaded">
    <div class="p-5">
      <div class="text-lg">
        Доставка гарантии
      </div>
    </div>

    <div class="p-5">

      <div v-if="deliveryRequested" class="alert alert-success">
        Заявка на отправку оригинала БГ принята
      </div>

      <div v-else-if="deliveryStatusSent" class="alert alert-success">
        Оригинал БГ отправлен
        <span v-if="delivery.sent_at">{{ delivery.sent_at }}</span>
        <span v-if="!delivery.receipt_code">
          Трек-код будет сообщен по факту поступления
        </span>
      </div>

      <validation-observer ref="deliveryForm" tag="div" class="row">
        <div
          v-if="!!delivery.receipt_code"
          class="col-12 receipt-code"
        >
          <div class="form-group">
            <label>Трек-код</label>
            <input
              :value="delivery.receipt_code"
              disabled
              type="text"
            >
          </div>
        </div>

        <div class="col-12 col-md-4">
          <div class="form-group">
            <label>Способ доставки</label>
            <yo-select
              v-model="delivery.type"
              :list="deliveryTypes"
              :disabled="isDisabled"
              option-key="title"
              value-key="type"
            />
          </div>
        </div>

        <div v-if="isCourier" class="col-12 col-md-4">
          <yo-validation v-slot="validation" :rules="{notEmptyAddress: true}" class="form-group">
            <yo-da-data
              v-model="delivery.address"
              :has-errors="validation.hasErrors"
              :disabled="isDisabled"
              label="Адрес доставки"
              name="address"
              placeholder="Адрес доставки"
            />
          </yo-validation>
        </div>

        <div class="col-12 col-md-6">
          <yo-validation v-slot="validation" :rules="{required: true}" class="form-group">
            <yo-input
              v-model="delivery.contact_fio"
              :has-errors="validation.hasErrors"
              :disabled="isDisabled"
              label="Контактное лицо"
              name="contact_fio"
              placeholder="Введите имя"
            />
          </yo-validation>
        </div>

        <div class="col-12 col-md-6">
          <yo-validation v-slot="validation" :rules="{required: true}" class="form-group">
            <yo-phone
              v-model="delivery.contact_phone"
              :has-errors="validation.hasErrors"
              :disabled="isDisabled"
              label="Контактный телефон"
              name="contact_phone"
              placeholder="Номер телефона"
            />
          </yo-validation>
        </div>

        <div v-if="isCourier || isPost" class="col-12">
          <div class="form-group">
            <label>Дополнительная информация</label>
            <textarea
              v-model="delivery.note"
              :disabled="isDisabled"
              type="text"
              class="form-control"
              rows="3"
              placeholder="Введите текст"
            />
          </div>
        </div>

        <!-- Отправить -->
        <div
          v-if="this.deliveryStatusNotRequested"
          class="form-group col-12 text-right mt-2"
        >
          <button @click="save" class="btn btn-primary  _sm">
            Запросить отправку БГ
          </button>
        </div>

      </validation-observer>
    </div>
  </div>
</template>

<script>
import { mapGetters } from "vuex";
import { DeliveryStatusEnum, DeliveryTypeEnum } from "@/js/api/Enums/EnumList";
import YoPhone from "@app/components/_ui/Specific/YoPhone.vue";
import { ValidationObserver } from "vee-validate";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import YoInput from "@app/components/_ui/YoInput.vue";
import YoDaData from "@app/components/_ui/Specific/YoDaData.vue";
import { mask } from 'vue-the-mask';
import ApiDeliveryService from "@/js/api/Bid/DeliveryService";
import YoSelect from "@app/components/_ui/YoSelect.vue";

export default {
  name: "DeliveryBlock",
  directives: {mask},
  components: {
    YoSelect,
    YoDaData,
    YoInput,
    YoValidation,
    YoPhone,
    ValidationObserver
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      delivery: 'bid/delivery',
      deliveryTypes: 'bid/deliveryTypes',
    }),
    deliveryStatus() {
      return DeliveryStatusEnum.from(this.delivery.status);
    },
    deliveryRequested() {
      return DeliveryStatusEnum.from(this.delivery.status)
        .equals(DeliveryStatusEnum.REQUESTED);
    },
    deliveryStatusSent() {
      return DeliveryStatusEnum.from(this.delivery.status)
        .equals(DeliveryStatusEnum.SENT);
    },
    deliveryStatusNotRequested() {
      return DeliveryStatusEnum.from(this.delivery.status)
        .equals(DeliveryStatusEnum.NOT_REQUESTED);
    },
    isDisabled() {
      return !this.deliveryStatusNotRequested;
    },
    isPost() {
      if (!this.delivery.type) {
        return false;
      }
      return DeliveryTypeEnum.from(this.delivery.type)
        .in(DeliveryTypeEnum.POST, DeliveryTypeEnum.EMS_POST);
    },
    isCourier() {
      if (!this.delivery.type) {
        return false;
      }
      return DeliveryTypeEnum.from(this.delivery.type)
        .in(DeliveryTypeEnum.COURIER, DeliveryTypeEnum.COURIER_DHL);
    },
  },
  data() {
    return {
      defaultDeliveryType: DeliveryTypeEnum.POST.id,
      deliveryDataLoaded: false,
    }
  },
  mounted() {
    this.$store.dispatch('bid/loadDeliveryInfo', this.bid.id)
      .then(() => {
        this.preFillDelivery();
        this.deliveryDataLoaded = true
      })
  },
  methods: {
    async save() {
      const valid = await this.$refs.deliveryForm.validate();
      if (!valid) {
        return;
      }
      this.$loader.show();
      try {
        // костыль
        await ApiDeliveryService.storeDeliveryInfo(this.bid.id, this.delivery);
        await this.$store.dispatch('bid/loadDeliveryInfo', this.bid.id);
        this.$toast.success('Успешно');
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },
    preFillDelivery() {
      if (this.deliveryTypes.find(item => item.type === this.defaultDeliveryType)) {
        this.delivery.type = this.defaultDeliveryType;
      }

      this.delivery.contact_fio = this.delivery.contact_fio || this.bid.principal.contact_name;
      this.delivery.contact_phone = this.delivery.contact_phone || this.bid.principal.contact_phone;
      this.delivery.address = this.delivery.address?.str ? this.delivery.address : this.bid.principal.real_address;

      // костыль для прохода валидации на беке
      this.delivery.recipient_fio = this.delivery.contact_fio || this.bid.principal.contact_name;
    },
  }
}
</script>
