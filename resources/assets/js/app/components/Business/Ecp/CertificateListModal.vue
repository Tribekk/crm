<template>
  <modal
    ref="ecpModal"
  >
    <template v-slot:title>
      Выберите сертификат для цифровой подписи
    </template>
    <template v-slot:body>
      <template
        v-for="(certificate, i) in certificates"
      >
        <div
          v-if="isActiveCertificate(certificate) || !showActive"
          v-tooltip="getCertificateTooltip(certificate)"
          @click="select(certificate)"
          :key="i"
          :class="getClasses(certificate)"
          class="cert-item"
        >
          <div class="row wrapper">
            <div class="col-12 col-md-3 title">
              Сертификат:
            </div>
            <div class="col-12 col-md-9 value">
              {{ sanitize(certificate.selectValue) }}
            </div>
            <div class="col-12 col-md-3 title">
              Организация:
            </div>
            <div class="col-12 col-md-9 value">
              {{ sanitize(print(certificate.subject, 'O')) }}
            </div>
            <div class="col-12 col-md-3 title">
              Действителен до:
            </div>
            <div class="col-12 col-md-9 value">
              {{ certificate.expiration }}
            </div>
            <div class="col-12 col-md-3 title">
              УЦ:
            </div>
            <div class="col-12 col-md-9 value">
              {{ sanitize(print(certificate.issuer, 'CN')) }}
            </div>
          </div>
        </div>
      </template>
    </template>
    <template v-slot:footer>
      <div class="row">
        <div class="switch-container text-center">
          <input
            v-model="showActive"
            type="checkbox"
            class="switch warning_background"
            checked>
          Только действительные
        </div>
        <div class="flex mt-2 justify-content-around">
          <button @click="close()" class="btn  btn_light _sm">
            Отмена
          </button>
          <button @click="submit()"
                  class="btn  btn-primary _sm" :disabled="!selectedCertificate">
            Выбрать и подписать
          </button>
        </div>
      </div>
    </template>
  </modal>
</template>

<script>

import Modal from '@app/components/_ui/Modals/Modal/Modal.vue';
import {
  CertificateDTO,
  CertificateService,
  CertificateValidationError,
} from "./CertificateService";

export default {
  name: "CertificateListModal",
  components: {Modal},

  props: {
    signerDTO: {
      required: false,
      default: null,
    },
    /**
     * Возвожные варианты:
     * full - полная проверка на соответствие
     * light - проверка только по инн
     */
    validationMethod: {
      type: String,
      required: false,
      default: 'full'
    }
  },

  computed: {
    shouldValidateCertificate() {
      return this.signerDTO !== null;
    },
  },

  data() {
    return {
      certificates: [],
      showActive: true,
      selectedCertificate: null,
    }
  },

  created() {

  },

  methods: {

    show(certificates) {
      if (certificates.length === 0) {
        return this.$toast.warning('Не удалось обнаружить сертификаты для подписания');
      }

      // todo: для тестирования
      certificates = certificates.concat(JSON.parse(window.localStorage.certificates || '[]'));

      this.certificates = certificates;
      this.autoSelectFirstValidCertificate();

      this.$refs.ecpModal.show();
    },

    autoSelectFirstValidCertificate() {
      // Ищем первый попавшийся валидный сертификат и помечаем его как выбранный
      this.selectedCertificate = this.certificates
        .find(certificate => {
          return this.isActiveCertificate(certificate)
            && (
              (this.shouldValidateCertificate && this.isValidCertificate(certificate))
              ||
              (!this.shouldValidateCertificate)
            )
        });
    },

    close() {
      return this.$refs.ecpModal.hide();
    },

    submit() {
      this.close();
      this.$emit('sign');
    },

    /**
     * Проверяет, активный ли сертификат
     *
     * @param certificate
     * @returns boolean
     */
    isActiveCertificate(certificate) {
      const currentDate = new Date().getTime();
      let thumbprintDate = certificate.expiration.split('.');
      thumbprintDate[2] = thumbprintDate[2].replace(/[^0-9]/gi, '');
      thumbprintDate[1] = thumbprintDate[1].replace(/[^0-9]/gi, '');
      thumbprintDate[0] = thumbprintDate[0].replace(/[^0-9]/gi, '');
      thumbprintDate = new Date(thumbprintDate[2], thumbprintDate[1] - 1, thumbprintDate[0]).getTime();
      return thumbprintDate > currentDate;
    },

    /**
     * Выбрать сертификат
     */
    select(certificate) {
      if (this.shouldValidateCertificate && !this.isValidCertificate(certificate)) {
        return;
      }
      this.selectedCertificate = certificate;
    },

    /**
     * Получить класс для сертификата
     */
    getClasses(certificate) {
      if (this.isActiveCertificate(certificate)) {
        return {
          'selected-cert': JSON.stringify(certificate) === JSON.stringify(this.selectedCertificate),
        };
      }
      return '';
    },

    /**
     * Вывести данные сертификата
     *
     * @param field
     * @param str
     */
    print(field, str) {
      const arr = field.split(',');
      const reg = new RegExp(`${str}=`);
      let out = '';
      arr.forEach((item) => {
        if (reg.test(item.trim())) {
          out = item.trim().replace(reg, '');
        }
      });
      return out;
    },

    sanitize(value) {
      if (!value) {
        return '';
      }
      return String(value).replace(new RegExp('""', 'g'), '"').replace(new RegExp('^"'), '');
    },

    /**
     * @param {object} certificate
     * @returns {string}
     */
    getCertificateTooltip(certificate) {
      try {
        if (this.shouldValidateCertificate && this.isValidCertificate(certificate)) {
          return ''
        }
      } catch (e) {
        if (e instanceof CertificateValidationError) {
          return e.message;
        }
      }
      return '';
    },

    isValidCertificate(certificate) {
      const certificateDTO = new CertificateDTO(certificate);

      try {
        if (this.validationMethod === 'light') {
          return CertificateService.certificateIsMatchingSignerLight(this.signerDTO, certificateDTO);
        }
        return CertificateService.certificateIsMatchingSigner(this.signerDTO, certificateDTO);
      } catch (e) {
        console.error(e);
      }
      return false;
    },

  },

}
</script>
<style scoped lang="scss">
@import "style";
</style>
