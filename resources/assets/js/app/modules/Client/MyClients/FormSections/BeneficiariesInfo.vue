<template>
  <accordion
    :state="state"
    title="Бенефициарные владельцы"
    description="Данные об учредителях участвующих в принятии решений в деятельности организации заявителя"
  >
    <div
      v-for="(item, index) in fields"
      :key="index"
      class="mb-3"
    >

      <div class="row mb-3">
        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="item.last_name"
              :has-errors="validation.hasErrors"
              label="Фамилия"
            />
          </yo-validation>
        </div>
        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="item.first_name"
              :has-errors="validation.hasErrors"
              label="Имя"
            />
          </yo-validation>
        </div>
        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="item.middle_name"
              :has-errors="validation.hasErrors"
              label="Отчество"
            />
          </yo-validation>
        </div>
        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-gender-select
              v-model="item.gender"
              :has-errors="validation.hasErrors"
              label="Пол"
            />
          </yo-validation>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-3">
          <yo-validation v-slot="validation" :rules="{required: true, validInn: true}">
            <yo-inn
              v-model="item.innfl"
              :has-errors="validation.hasErrors"
              label="ИНН"
              placeholder="Введите ИНН"
            />
          </yo-validation>
        </div>

        <div class="col-3">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-share
              v-model="item.share"
              :has-errors="validation.hasErrors"
              label="Доля в бизнесе, %"
              placeholder="Введите долю"
            />
          </yo-validation>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-12">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-yes-no-radio
              v-model="item.is_public_person"
              :has-errors="validation.hasErrors"
              label="Является ли Бенефициарный владелец публичным должностным лицом или его близким родственником (супруг(а),
                мать, отец, полнородные или не полнородные брат, или сестра, сын, дочь, (усыновитель или усыновленный)
                или действует(е) от имени указанных лиц?"
            />
          </yo-validation>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-12">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-yes-no-radio
              v-model="item.is_guarantor"
              :has-errors="validation.hasErrors"
              label="Является поручителем"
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
              v-model="item.birth_date"
              :has-errors="validation.hasErrors"
              label="Дата рождения"
            />
          </yo-validation>
        </div>
        <div class="col-sm-6">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="item.birth_place"
              :has-errors="validation.hasErrors"
              label="Место рождения (точно как в паспорте)"
            />
          </yo-validation>
        </div>
        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-country-select
              v-model="item.citizenship"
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
              v-model="item.document_series"
              :has-errors="validation.hasErrors"
              label="Серия"
            />
          </yo-validation>
        </div>
        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-document-number
              v-model="item.document_number"
              :has-errors="validation.hasErrors"
              label="Номер"
            />
          </yo-validation>
        </div>
        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{required: true, notFuture: true, notTooOld: true}">
            <yo-date
              v-model="item.document_date"
              :has-errors="validation.hasErrors"
              label="Дата выдачи"
            />
          </yo-validation>
        </div>
        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-da-data-fms
              v-model="item.document_code"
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
              v-model="item.document_issued"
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
              v-model="item.legal_address"
              :has-errors="validation.hasErrors"
              label="Адрес места жительства (регистрации)"
            />
          </yo-validation>
        </div>
      </div>

      <div
        v-if="fields.length > 1"
        class="row mb-3"
      >
        <div class="col-12">
          <yo-button
            @click="() => confirmRemove(index)"
            class="justify-content-end mt-1"
            class-list="_sm _danger"
            label="Удалить"
          />
        </div>
      </div>
    </div>

    <yo-button
      @click="add"
      class-list="_sm btn-primary"
      label="Добавить бенефициара"
    />
  </accordion>
</template>

<script>
import {SectionsStateEnum} from "@/js/api/Enums/EnumList";
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import YoInput from "@app/components/_ui/YoInput.vue";
import YoGenderSelect from "@app/components/_ui/Specific/YoGenderSelect.vue";
import YoInn from "@app/components/_ui/Specific/YoInn.vue";
import YoShare from "@app/components/_ui/Specific/YoShare.vue";
import {extend} from "vee-validate";
import {notTooOld, validInn} from "@app/util/validate/custom-rules";
import YoYesNoRadio from "@app/components/_ui/Specific/YoYesNoRadio.vue";
import YoDaDataFms from "@app/components/_ui/Specific/YoDaDataFms.vue";
import YoDate from "@app/components/_ui/YoDate.vue";
import YoDocumentNumber from "@app/components/_ui/Specific/YoDocumentNumber.vue";
import YoDocumentSeries from "@app/components/_ui/Specific/YoDocumentSeries.vue";
import YoDaData from "@app/components/_ui/Specific/YoDaData.vue";
import YoCountrySelect from "@app/components/_ui/Specific/YoCountrySelect.vue";
import YoButton from "@app/components/_ui/YoButton.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";

extend("validInn", validInn);
extend("notTooOld", notTooOld);

export default {
  name: "BeneficiariesInfo",

  components: {
    YoButton,
    YoCountrySelect,
    YoDaData,
    YoDocumentSeries,
    YoDocumentNumber,
    YoDate,
    YoDaDataFms,
    YoYesNoRadio,
    YoShare,
    YoInn,
    YoGenderSelect,
    YoInput,
    YoValidation,
    Accordion
  },

  props: {
    fields: {
      type: Array,
      required: true
    },
    state: {
      type: SectionsStateEnum
    }
  },

  created() {
    if (!this.fields.length) {
      this.add()
    }
  },

  methods: {
    add() {
      this.fields.push({});
    },
    remove(index) {
      this.fields.splice(index, 1);
    },
    confirmRemove(index) {
      return ConfirmModal.show({
        title: 'Удаление бенефициара',
        message: 'Вы уверены, что хотите удалить бенефициара?',
        confirmText: 'Да',
        confirmHandler: () => {
          this.remove(index);
          ConfirmModal.hide();
        }
      });
    },
  }
}
</script>
