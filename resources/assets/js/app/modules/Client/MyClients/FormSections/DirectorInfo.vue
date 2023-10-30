<template>
  <accordion
    :state="state"
    title="Исполнительный орган"
    description="Информация об исполнительном органе организации заявителя"
  >
    <div class="row mb-3">
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-input
            v-model="fields.last_name"
            :has-errors="validation.hasErrors"
            label="Фамилия"
          />
        </yo-validation>
      </div>
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-input
            v-model="fields.first_name"
            :has-errors="validation.hasErrors"
            label="Имя"
          />
        </yo-validation>
      </div>
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-input
            v-model="fields.middle_name"
            :has-errors="validation.hasErrors"
            label="Отчество"
          />
        </yo-validation>
      </div>
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-gender-select
            v-model="fields.gender"
            :has-errors="validation.hasErrors"
            label="Пол"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-input
            v-model="fields.position"
            :has-errors="validation.hasErrors"
            label="Должность"
          />
        </yo-validation>
      </div>
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-share
            v-model="fields.share"
            :has-errors="validation.hasErrors"
            label="Доля, %"
            placeholder="Введите долю"
          />
        </yo-validation>
      </div>
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{ required: true, validInn: true }">
          <yo-inn
            v-model="fields.innfl"
            :has-errors="validation.hasErrors"
            label="ИНН"
            placeholder="Введите ИНН"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-12">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-yes-no-radio
            v-model="fields.is_public_person"
            :has-errors="validation.hasErrors"
            label="Является ли иностранным публичным должностным лицом, должностным лицом публичных международных
              организаций, а также лицом, замещающим (занимающим) государственные должности РФ, должности членов
              Совета
              директоров ЦБ РФ, должности федеральной государственной службы, назначение на которые и освобождение от
              которых осуществляются Президентом РФ или Правительством РФ, должности в ЦБ РФ, государственных
              корпорациях и иных организациях, созданных РФ на основании федеральных законов, включенные в перечни
              должностей, определяемые Президентом РФ."
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-12">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-yes-no-radio
            v-model="fields.is_relative_to_public_person"
            :has-errors="validation.hasErrors"
            label="Является ли родственником по отношению к иностранным публичным должностным лицам, должностным лицам
              публичных международных организаций, а также лицам, замещающим (занимающим) государственные должности РФ,
              должности членов Совета директоров ЦБ РФ, должности федеральной государственной службы, назначение на
              которые и освобождение от которых осуществляются Президентом РФ или Правительством РФ, должности в ЦБ РФ,
              государственных корпорациях и иных организациях, созданных РФ на основании федеральных законов, включенные
              в перечни должностей, определяемые Президентом РФ."
          />
        </yo-validation>
      </div>
    </div>

    <div class="row">
      <h6 class="font-normal text-base sm:text-lg my-4 col-cm-12">
        Реквизиты документа, удостоверяющего личность
      </h6>
    </div>

    <div class="row mb-3">
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{required: true, notTooOld: true}">
          <yo-date
            v-model="fields.birth_date"
            :has-errors="validation.hasErrors"
            label="Дата рождения"
          />
        </yo-validation>
      </div>
      <div class="col-sm-6">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-input
            v-model="fields.birth_place"
            :has-errors="validation.hasErrors"
            label="Место рождения (точно как в паспорте)"
          />
        </yo-validation>
      </div>
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{ required: true}">
          <yo-country-select
            v-model="fields.citizenship"
            :has-errors="validation.hasErrors"
            label="Гражданство"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-document-series
            v-model="fields.document_series"
            :has-errors="validation.hasErrors"
            label="Серия"
          />
        </yo-validation>
      </div>
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-document-number
            v-model="fields.document_number"
            :has-errors="validation.hasErrors"
            label="Номер"
          />
        </yo-validation>
      </div>
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{required: true, notFuture: true, notTooOld: true}">
          <yo-date
            v-model="fields.document_date"
            :has-errors="validation.hasErrors"
            label="Дата выдачи"
          />
        </yo-validation>
      </div>
      <div class="col-sm-3">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-da-data-fms
            v-model="fields.document_code"
            :has-errors="validation.hasErrors"
            label="Код подразделения"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-6">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-input
            v-model="fields.document_issued"
            :has-errors="validation.hasErrors"
            label="Кем выдан"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-12">
        <yo-validation v-slot="validation" :rules="{required: true, notEmptyAddress: true, isVerifiedAddress: true}">
          <yo-da-data
            v-model="fields.legal_address"
            :has-errors="validation.hasErrors"
            label="Адрес места жительства (регистрации)"
            @input="syncAddresses"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-12">
        <yo-validation v-slot="validation" :rules="{required: true, notEmptyAddress: true, isVerifiedAddress: true}">
          <yo-da-data
            v-model="fields.real_address"
            :has-errors="validation.hasErrors"
            label="Фактический адрес – адрес местонахождения"
            :disabled="fields.is_real_address_equals_address"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-6">
        <yo-validation v-slot="validation">
          <yo-checkbox
            v-model="fields.is_real_address_equals_address"
            :has-errors="validation.hasErrors"
            label="Совпадает с адресом регистрации"
            @input="syncAddresses"
          />
        </yo-validation>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-6">
        <yo-validation v-slot="validation" :rules="{required: true}">
          <yo-yes-no-radio
            v-model="fields.is_signer"
            :has-errors="validation.hasErrors"
            label="Является ли Исполнительный орган подписантом по договору гарантии?"
          />
        </yo-validation>
      </div>
    </div>
  </accordion>
</template>

<script>
import {SectionsStateEnum} from "@/js/api/Enums/EnumList";
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import YoInput from "@app/components/_ui/YoInput.vue";
import YoGenderSelect from "@app/components/_ui/Specific/YoGenderSelect.vue";
import YoShare from "@app/components/_ui/Specific/YoShare.vue";
import YoInn from "@app/components/_ui/Specific/YoInn.vue";
import {extend} from "vee-validate";
import {isVerifiedAddress, notEmptyAddress, notFuture, notTooOld, validInn} from "@app/util/validate/custom-rules";
import YoYesNoRadio from "@app/components/_ui/Specific/YoYesNoRadio.vue";
import YoDate from "@app/components/_ui/YoDate.vue";
import YoCountrySelect from "@app/components/_ui/Specific/YoCountrySelect.vue";
import YoDaDataFms from "@app/components/_ui/Specific/YoDaDataFms.vue";
import YoDocumentNumber from "@app/components/_ui/Specific/YoDocumentNumber.vue";
import YoDocumentSeries from "@app/components/_ui/Specific/YoDocumentSeries.vue";
import YoDaData from "@app/components/_ui/Specific/YoDaData.vue";
import YoCheckbox from "@app/components/_ui/YoCheckbox.vue";

extend("validInn", validInn);
extend("notTooOld", notTooOld);
extend("notFuture", notFuture);
extend("notEmptyAddress", notEmptyAddress);
extend("isVerifiedAddress", isVerifiedAddress);

export default {
  name: "DirectorInfo",

  components: {
    YoCheckbox,
    YoDaData,
    YoDocumentSeries,
    YoDocumentNumber,
    YoDaDataFms,
    YoCountrySelect,
    YoDate,
    YoYesNoRadio,
    YoInn,
    YoShare,
    YoGenderSelect,
    YoInput,
    YoValidation,
    Accordion,
  },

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
      if (this.fields.is_real_address_equals_legal && this.fields.legal_address) {
        this.fields.real_address = this.fields.legal_address
      }
    }
  }

}
</script>
