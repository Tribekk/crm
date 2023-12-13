<template>
  <accordion
    :state="state"
    title="Данные заявителя"
    description="Информация об организационно правовой основе и регистрационные данные"
  >
    <div class="row mb-3 items-end">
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
            label="Контактный телефон!"
          />
        </yo-validation>
      </div>

    </div>

    <div class="row mb-3 items-end">
      <div class="col-sm-4">
        <yo-validation v-slot="validation" :rules="{ required: true }">
          <yo-input
            v-model="fields.contact_position"
            :has-errors="validation.hasErrors"
            label="Должность контактного лица"
          />
        </yo-validation>
      </div>
      <div class="col-sm-4">
        <yo-validation v-slot="validation" :rules="{ required: true }">
          <yo-yes-no-select
            v-model="fields.has_site"
            :has-errors="validation.hasErrors"
            label="У организации есть веб-сайт"
          />
        </yo-validation>
      </div>
      <div class="col-sm-4">
        <yo-validation v-slot="validation">
          <yo-input
            v-model="fields.contact_site"
            :has-errors="validation.hasErrors"
            label="Сайт"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row">
      <h6 class="font-normal text-base sm:text-lg my-4 col-cm-12">
        Расчетный счет
      </h6>
    </div>

    <div class="row mb-3 items-end">
      <div class="col-sm-4">
        <yo-validation
          v-slot="validation" :rules="{required: true, validBankAccountNumber: true}">
          <yo-bank-account-number
            v-model="fields.bank_account_number"
            :has-errors="validation.hasErrors"
            label="Номер р/с"
          />
        </yo-validation>
      </div>
      <div class="col-sm-4">
        <yo-validation
          v-slot="validation" :rules="{required: true, validBik: true}">
          <yo-bank-bik
            v-model="fields.bank_bik"
            :has-errors="validation.hasErrors"
            label="БИК Банка"
          />
        </yo-validation>
      </div>
      <div class="col-sm-4">
        <yo-validation v-slot="validation">
          <yo-input
            v-model="fields.bank_name"
            :has-errors="validation.hasErrors"
            label="Наименование Банка"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3 items-end">
      <div class="col-sm-4">
        <yo-validation
          v-slot="validation" :rules="{required: true}">
          <yo-bank-account-number
            v-model="fields.bank_correspondent_account"
            :has-errors="validation.hasErrors"
            label="Кор. счет Банка"
          />
        </yo-validation>
      </div>
      <div class="col-sm-4">
        <yo-validation
          v-slot="validation" :rules="{ required: true }">
          <yo-yes-no-select
            v-model="fields.has_bank_file_cabinet_debt"
            :has-errors="validation.hasErrors"
            label="Имеет текущую картотеку неоплаченных расчетных документов к банковским счетам Клиента"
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
        />
      </yo-validation>
    </div>
    <div class="row mb-3">
      <div class="col-sm-12">
        <yo-validation
          v-slot="validation">
          <yo-checkbox
            v-model="fields.is_real_address_equals_legal"
            :has-errors="validation.hasErrors"
            label="Совпадает с юридическим адресом"
            @input="syncAddresses"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row">
      <h6 class="font-normal text-base sm:text-lg my-4 col-cm-12">
        Прочее
      </h6>
    </div>

    <div class="row mb-3 items-end">
      <div class="col-sm-4">
        <yo-validation v-slot="validation" :rules="{ required: true }">
          <yo-yes-no-select
            v-model="fields.has_property_availability"
            :has-errors="validation.hasErrors"
            label="Наличие недвижимости в активах бизнеса"
          />
        </yo-validation>
      </div>
      <div class="col-sm-4">
        <yo-validation v-slot="validation" :rules="{ required: true }">
          <yo-input-numeric
            v-model="fields.number_employees"
            :has-errors="validation.hasErrors"
            label="Количество сотрудников (ед.)"
          />
        </yo-validation>
      </div>
      <div class="col-sm-4">
        <yo-validation v-slot="validation" :rules="{ required: true }">
          <yo-yes-no-select
            v-model="fields.has_less_hundred_employees"
            :has-errors="validation.hasErrors"
            label="Количество работников в штате Клиента <b>не</b> более 100 человек"
          />
        </yo-validation>
      </div>
    </div>

  </accordion>
</template>

<script>
import YoCheckbox from "@app/components/_ui/YoCheckbox.vue";
import YoDaData from "@app/components/_ui/Specific/YoDaData.vue";
import YoBankBik from "@app/components/_ui/Specific/YoBankBik.vue";
import YoBankAccountNumber from "@app/components/_ui/Specific/YoBankAccountNumber.vue";
import YoYesNoSelect from "@app/components/_ui/Specific/YoYesNoSelect.vue";
import YoInput from "@app/components/_ui/YoInput.vue";
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import {extend} from "vee-validate";
import {regex, required} from "vee-validate/dist/rules";
import {
  isVerifiedAddress,
  notEmptyAddress,
  validBankAccountNumber,
  validBik,
  validPhone
} from "@app/util/validate/custom-rules";
import { SectionsStateEnum } from "@/js/api/Enums/EnumList";
import YoInputNumeric from "@app/components/_ui/YoInputNumeric.vue";

extend("regex", regex);
extend("required", required);
extend("validBik", validBik);
extend("validPhone", validPhone);
extend("validBankAccountNumber", validBankAccountNumber);
extend("notEmptyAddress", notEmptyAddress);
extend("isVerifiedAddress", isVerifiedAddress);

export default {
  name: "ApplicantInfo",

  props: {
    fields: {
      type: Object,
      required: true
    },
    state: {
      type: SectionsStateEnum
    }
  },

  components: {
    YoInputNumeric,
    YoCheckbox,
    YoDaData,
    YoBankBik,
    YoBankAccountNumber,
    YoYesNoSelect,
    YoInput,
    Accordion,
    YoValidation
  },

  methods: {
    syncAddresses() {
      if (this.fields.is_real_address_equals_legal && this.fields.legal_address) {
        this.fields.real_address = this.fields.legal_address
      }
    }
  }
}
</script>
