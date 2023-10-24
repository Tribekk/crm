<template>
  <div>
    <div
      v-if="showSuccessSendAlert"
      class="alert alert-success">
      Запрос на изменения в гарантию передан в банк
    </div>
    <div
      v-if="showBankDocuments"
      class="row"
    >
      <div class="col-12">
        <template v-for="document in bankDocuments">
          <document-wrapper
            v-if="showDocument(document)"
            @input="files => documentChange(document, files)"
            :bid-id="bid.id"
            :change-number="changeData.changeNumber"
            :document="document"
            :is-editable="isEditableForm"
            :key="document.name"
          />
        </template>
      </div>
    </div>
    <signing-link
      v-if="showSigningLink"
      :change-number="changeData.changeNumber"
      class="mb-4"
    />
    <signing-section
      v-if="showSigningSection"
      @signed="signed"
      :change-number="changeData.changeNumber"
      :documents="this.bankDocumentsForSigning"
      class="mb-4"
    />
    <div class="row">
      <div class="col-md-4">
        <yo-input
          :value="changeData.changeNumber"
          :disabled="true"
          class="form-group"
          label="Номер изменения"
        />
      </div>
      <div class="col-md-4">
        <yo-currency-input
          v-model="execSum"
          :disabled="inputDisabled"
          class="form-group"
          label="Сумма заявки, ₽"
        />
      </div>
      <div class="col-md-4">
        <yo-date
          v-model="dateFinish"
          :disabled="inputDisabled"
          class="form-group"
          label="Дата окончания"
        />
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <yo-text
          v-model="changeData.comment"
          :disabled="inputDisabled"
          class="form-group"
          label="Комментарий"
          rows="5"
        />
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <template v-for="document in clientDocuments">
          <document-wrapper
            v-if="showDocument(document)"
            @input="files => documentChange(document, files)"
            :bid-id="bid.id"
            :change-number="changeData.changeNumber"
            :document="document"
            :is-editable="isEditableForm"
            :key="document.name"
          />
        </template>
      </div>
    </div>
    <div
      v-if="showDocumentsHint"
      class="row"
    >
      <div class="col-12">
        <i>
          * Для запроса изменений загрузите один из обязательных документов - <b>Письмо принципала</b> или <b>Письмо
          бенефициара</b>.<br>
          <b>Дополнительный документ</b> может быть загружен по необходимости
        </i>
      </div>
    </div>
    <div
      v-if="isEditableForm"
      class="row mt-4"
    >
      <div class="col-12">
        <span v-tooltip="sendButtonTooltip">
          <button
            @click="confirmSending"
            :disabled="sendButtonDisabled"
            class="btn btn-primary _sm "
          >
            Отправить в банк
          </button>
        </span>
      </div>
    </div>

  </div>
</template>

<script>
import {mapGetters} from "vuex";
import _ from 'lodash';
import YoInput from "@app/components/_ui/YoInput.vue";
import YoCurrencyInput from "@app/components/_ui/YoCurrencyInput.vue";
import YoDate from "@app/components/_ui/YoDate.vue";
import YoText from "@app/components/_ui/YoText.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import ApiChangesService from "@/js/api/Bid/ChangesService";
import {safePropertyChange} from "@app/util/vue-helper";
import AlertModal from "@app/components/_ui/Modals/AlertModal/AlertModal.vue";
import {localeSum} from "@app/util/helper";
import DocumentWrapper from "@app/modules/Client/Bid/New/Changes/ChangeBlock/DocumentWrapper/DocumentWrapper.vue";
import SigningLink from "@app/modules/Client/Bid/New/Changes/ChangeBlock/SigningLink/SigningLink.vue";
import SigningSection from "@app/modules/Client/Bid/New/Changes/ChangeBlock/SigningSection/SigningSection.vue";

export default {
  name: "ChangeBlock",
  components: {
    SigningSection,
    SigningLink,
    DocumentWrapper,
    YoText,
    YoDate,
    YoCurrencyInput,
    YoInput,
  },
  props: {
    changeData: {
      required: true,
      type: Object,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
    execSum: {
      get() {
        if (_.isNil(this.changeData.execSum)) {
          return this.bid.extended.exec_sum;
        }
        return this.changeData.execSum;
      },
      set(value) {
        this.changeData.execSum = value
      }
    },
    dateFinish: {
      get() {
        if (_.isNil(this.changeData.dateFinish)) {
          return this.bid.date_finish;
        }
        return this.changeData.dateFinish;
      },
      set(value) {
        this.changeData.dateFinish = value;
      }
    },
    isSumChanged() {
      return this.bid.extended.exec_sum !== this.execSum;
    },
    isDateChanged() {
      return this.bid.date_finish !== this.dateFinish;
    },
    showBankDocuments() {
      return this.changeData.changeStatus > 1;
    },
    isEditableForm() {
      return this.changeData.changeStatus === null;
    },
    inputDisabled() {
      return !this.isEditableForm;
    },
    showSuccessSendAlert() {
      return this.changeData.changeStatus === 1;
    },
    clientDocuments() {
      const filter = document => this.applyDocuments.includes(document.name);
      return this.changeData.documents.filter(filter)
    },
    bankDocuments() {
      const filter = document => !this.applyDocuments.includes(document.name);
      return this.changeData.documents.filter(filter)
    },
    bankDocumentsForSigning() {
      return this.bankDocuments
        .filter(document => document.name !== 'doc_scan_change')
    },
    requiredDocumentsUploaded() {
      const requiredDocuments = ['doc_beneficiar_letter', 'doc_principal_letter'];
      return this.clientDocuments
        .some(document => document.uploaded && requiredDocuments.includes(document.name));
    },
    sendRestrictions() {
      const errors = [];

      if (!this.requiredDocumentsUploaded) {
        errors.push('Не загружены необходимые документы');
      }

      if (!this.changeData.comment) {
        errors.push('Отсутствует комментарий');
      }

      return errors;
    },
    sendButtonTooltip() {
      return this.sendRestrictions.join('<br>');
    },
    sendButtonDisabled() {
      return this.sendRestrictions.length > 0;
    },
    showSigningLink() {
      if (!this.$store.getters['user/isAgent']) {
        return false;
      }
      return this.changeData.changeStatus === 2;
    },
    showSigningSection() {
      if (!this.$store.getters['user/isClient']) {
        return false;
      }
      return this.changeData.changeStatus === 2;
    },
    showDocumentsHint() {
      return this.changeData.changeStatus === null;
    },
  },
  data() {
    return {
      // Список документов, которые прикрепляет клиент для подачи заявки на изменение
      applyDocuments: [
        'doc_beneficiar_letter', 'doc_principal_letter', 'doc_additional',
      ]
    }
  },
  methods: {
    documentChange(document, file) {
      this.$loader.show();
      const data = {
        changeNumber: this.changeData.changeNumber,
        documentName: document.name,
        file
      };

      return ApiChangesService.uploadDocument(this.bid.id, data)
        .then(() => {
          this.$toast.success('Успешно');
          document.uploaded = true;
        })
        .catch(() => this.$toast.error('Произошла ошибка'))
        .finally(() => this.$loader.hide());
    },
    confirmSending() {
      return ConfirmModal.show({
        title: 'Запрос изменений',
        message: 'Отправить заявку на запрос изменений в банк?',
        confirmHandler: () => {
          ConfirmModal.hide();
          this.sendToBank();
        },
        confirmText: 'Отправить',
        declineText: 'Отмена',
      });
    },
    sendToBank() {
      const data = {
        changeNumber: this.changeData.changeNumber,
        comment: this.changeData.comment,
        execSum: this.execSum,
        dateFinish: this.dateFinish,
        isSumChanged: this.isSumChanged,
        isDateChanged: this.isDateChanged,
      };

      this.$loader.show();
      return ApiChangesService.sendToBank(this.bid.id, data)
        .then(({sum, change}) => {
          safePropertyChange(this.changeData, change);
          this.showSuccessAlertModal(sum);
        })
        .catch(error => {
          console.error(error);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide());
    },
    showSuccessAlertModal(commissionSum) {
      return AlertModal.show({
        title: 'Изменения запрошены',
        message: `Сумма комиссии ₽ ${(localeSum(commissionSum))}`,
      });
    },
    showDocument(document) {
      if (document.name === 'doc_scan_change') {
        return document.uploaded && this.changeData.changeStatus === 4;
      }
      if (this.changeData.changeStatus >= 1) {
        return document.uploaded;
      }
      return true;
    },
    signed(change) {
      safePropertyChange(this.changeData, change);
    }
  }
}
</script>
