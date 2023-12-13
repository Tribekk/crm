<template>
  <accordion
    :state="state"
    title="Общие данные"
    description="Информация об организационно правовой основе и регистрационные данные"
  >
    <div class="row mb-3">
      <div class="col-sm-12">
        <yo-validation v-slot="validation" :rules="{ required: true }">
          <yo-input
            v-model="fields.full_name"
            :has-errors="validation.hasErrors"
            label="Наименование"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-4">
        <yo-validation v-slot="validation" :rules="{ required: true, validInn: true }">
          <yo-inn
            v-model="fields.inn"
            :has-errors="validation.hasErrors"
            label="ИНН"
            placeholder="Введите ИНН"
          />
        </yo-validation>
      </div>
      <div class="col-sm-4">
        <yo-validation v-slot="validation" :rules="{ required: true }">
          <yo-input
            v-model="fields.contact_name"
            :has-errors="validation.hasErrors"
            label="Контактное лицо"
          />
        </yo-validation>
      </div>
      <div class="col-sm-4">
        <yo-validation v-slot="validation" :rules="{ required: true }">
          <yo-input
            v-model="fields.contact_phone"
            :has-errors="validation.hasErrors"
            label="Контактный телефон2"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-4">
        <yo-validation v-slot="validation" :rules="{ required: true }">
          <yo-input
            v-model="fields.contact_email"
            :has-errors="validation.hasErrors"
            label="Контактный email"
          />
        </yo-validation>
      </div>
      <div class="col-sm-4">
        <yo-validation v-slot="validation" :rules="{ required: true }">
          <yo-input
            v-model="fields.contact_position"
            :has-errors="validation.hasErrors"
            label="Должность контактного лица"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-12">
        <yo-validation
          v-slot="validation" :rules="{required: true, notEmptyAddress: true, isVerifiedAddress: true}">
          <yo-da-data
            v-model="fields.legal_address"
            :has-errors="validation.hasErrors"
            label="Юридический адрес – адрес регистрации"
            @input="syncAddresses"
          />
        </yo-validation>
      </div>
    </div>
    <div class="row mb-3">
      <yo-validation
        v-slot="validation" :rules="{required: true, notEmptyAddress: true, isVerifiedAddress: true}">
        <yo-da-data
          v-model="fields.real_address"
          :has-errors="validation.hasErrors"
          label="Фактический адрес – адрес местонахождения"
          :disabled="fields.is_real_address_equals_legal"
          @input="syncAddresses"
        />
      </yo-validation>
    </div>
    <div class="row mb-3">
      <div class="col-sm-12">
        <yo-validation v-slot="validation">
          <yo-checkbox
            v-model="fields.is_real_address_equals_legal"
            :has-errors="validation.hasErrors"
            label="Совпадает с юридическим адресом"
            @input="syncAddresses"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <yo-validation
        v-slot="validation" :rules="{required: true, notEmptyAddress: true, isVerifiedAddress: true}">
        <yo-da-data
          v-model="fields.post_address"
          :has-errors="validation.hasErrors"
          label="Почтовый адрес"
          :disabled="fields.is_post_address_equals_real"
        />
      </yo-validation>
    </div>
    <div class="row mb-3">
      <div class="col-sm-12">
        <yo-validation
          v-slot="validation" :rules="{required: true}">
          <yo-checkbox
            v-model="fields.is_post_address_equals_real"
            :has-errors="validation.hasErrors"
            label="Совпадает с фактическим адресом"
            @input="syncAddresses"
          />
        </yo-validation>
      </div>
    </div>
  </accordion>
</template>

<script>
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import {SectionsStateEnum} from "@/js/api/Enums/EnumList";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import YoInput from "@app/components/_ui/YoInput.vue";
import YoInn from "@app/components/_ui/Specific/YoInn.vue";
import {extend} from "vee-validate";
import {isVerifiedAddress, notEmptyAddress, validInn} from "@app/util/validate/custom-rules";
import YoDaData from "@app/components/_ui/Specific/YoDaData.vue";
import YoCheckbox from "@app/components/_ui/YoCheckbox.vue";

extend("validInn", validInn);
extend("notEmptyAddress", notEmptyAddress);
extend("isVerifiedAddress", isVerifiedAddress);

export default {
  name: "BasicInfo",

  components: {YoCheckbox, YoDaData, YoInn, YoInput, YoValidation, Accordion},

  props: {
    fields: {
      type: Object,
      required: true
    },
    state: {
      type: SectionsStateEnum
    }
  },

  methods: {
    syncAddresses() {
      if (this.fields.is_real_address_equals_legal && this.fields.real_address) {
        this.fields.real_address = this.fields.legal_address
      }

      if (this.fields.is_post_address_equals_real && this.fields.real_address) {
        this.fields.post_address = this.fields.real_address
      }
    }
  }
}
</script>
