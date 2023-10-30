<template>
  <div class="signing-page content p-10">
    <template v-if="dataLoaded">
      <template v-if="!hasErrors">
        <div class="logo-container mt-2">
          <div class="yofin-logo"></div>
        </div>
        <div class="mt-4">
          <h2 class="text-center">
            Подпишите документы для направления заявки партнерам
          </h2>
        </div>
        <div class="banks-list text-center mt-4">
          <template v-for="bankSlug in bidInfo.bankSlugs">
            <bank-logo
              v-tooltip="getBankName(bankSlug)"
              :bank-slug="bankSlug"
              :key="`bank-logo-${bankSlug}`"
              width="45"
            />
          </template>
        </div>
        <div class="bid-info mt-4">
          <div class="grid grid-cols-12 xl:grid-cols-12 md:gap-10 gap-4">
            <div
              class="bid-info-item col-span-6 sm:col-span-4 md:col-span-3 lg:col-span-3 xl:col-span-3 2xl:col-span-3">
              <div class="text-gray-500">
                Продукт
              </div>
              <div class="mt-1">
                {{ ContractTypeEnum.from(bidInfo.contractType).getTitle() }}
              </div>
            </div>
            <div
              class="bid-info-item col-span-6 sm:col-span-4 md:col-span-3 lg:col-span-3 xl:col-span-3 2xl:col-span-3">
              <div class="text-gray-500">
                Сумма заявки
              </div>
              <div class="mt-1">
                {{ bidInfo.execSum | localeSum }} руб.
              </div>
            </div>
            <div
              class="bid-info-item col-span-6 sm:col-span-4 md:col-span-3 lg:col-span-3 xl:col-span-3 2xl:col-span-3">
              <div class="text-gray-500">
                Дата окончания
              </div>
              <div class="mt-1">
                {{ bidInfo.dateIssue | formatDate }}
              </div>
            </div>
            <div
              class="bid-info-item col-span-6 sm:col-span-4 md:col-span-3 lg:col-span-3 xl:col-span-3 2xl:col-span-3">
              <div class="text-gray-500">
                Срок
              </div>
              <div class="mt-1">
                {{ bidInfo.bgDays }} {{ message('day', bidInfo.bgDays) }}
              </div>
            </div>
          </div>
        </div>
        <div class="mt-5 flex flex-col md:flex-row gap-4">
          <yo-button
              @click="confirmSign"
              label="Подписать документы"
              class-list="btn-primary w-100 text-black"
          />
          <yo-button
              :href="bulkDownloadUrl"
              label="Скачать все"
              class-list="btn btn-outline-primary nowrap"
          >
            <template #before-icon>
              <svg-download class="lucide w-4 h-4 mr-3"/>
            </template>
          </yo-button>
        </div>
        <template
            v-if="shouldRenderDocumentsList"
        >
          <div
              v-for="document in filteredDocumentList"
              :key="`${document.name}.${document.bidId}`"
              class="row mt-5"
          >
            <div class="col-12">
              <document-wrapper
                  :document="document"
                  :document-icon-class="getDocumentIconClass(document)"
                  :is-multi-bank="isMultiBank"
              />
            </div>
          </div>
        </template>
        <div
            v-if="shouldRenderAdditionalButtonsRow"
            class="mt-5 flex flex-col md:flex-row gap-4"
        >
          <yo-button
            @click="confirmSign"
            label="Подписать документы"
            class-list="btn-primary w-100 text-black"
          />
          <yo-button
            :href="bulkDownloadUrl"
            label="Скачать все"
            class-list="btn btn-outline-primary nowrap"
          >
            <template #before-icon>
              <svg-download class="lucide w-4 h-4 mr-3"/>
            </template>
          </yo-button>
        </div>
      </template>
      <template v-else>
        <div class="alert alert-danger text-center mt-10">
          <template v-if="hasErrors">
            {{ errorsString }}
          </template>
          <template v-else>
            Не удалось получить список документов от банка
          </template>
        </div>
        <div class="text-center mt-10">
          <yo-button
            @click="logout"
            label="Выйти"
          />
        </div>
      </template>
      <div class="bottom-block mt-20">
        <div class="help-title">
          Если вам нужна помощь, обратитесь в техническую поддержку YoFin
        </div>
        <div class="phone-number mt-4">
          8 (800) 600 69 18
        </div>
        <div class="sub-title">
          (звонок бесплатный)
        </div>
      </div>
    </template>
    <template v-else>
      <site-loading/>
    </template>
  </div>
</template>

<script>
import ApiClientSigningService from "@/js/api/Bid/ClientSigningService";
import _ from "lodash";
import DocumentWrapper from "@app/modules/Client/Bid/New/ClientSigningPage/DocumentWrapper.vue";
import Ecp from '@app/components/Business/Ecp'
import {CertificateDTO, CertificateService, SignerDTO} from '@app/components/Business/Ecp/CertificateService'
import YoButton from "@app/components/_ui/YoButton.vue";
import confirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import {getBackendValidationErrorsPlain} from "@app/util/helper";
import {BidStatusEnum, HashTypeEnum, ContractTypeEnum} from "@/js/api/Enums/EnumList";
import SiteLoading from "@app/components/_ui/Loaders/SiteLoading/SiteLoading.vue";
import {getBankName} from "@/js/api/Enums/BankSlugEnum";
//import {logout} from '@app/util/AuthProvider';
import AuthorizationService from "@/js/api/Base/AuthorizationService";
import qs from "qs";
import ApiDocumentsService from "@/js/api/Bid/DocumentsService";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";
import {localeSum} from "@app/util/helper";
import {format} from "date-fns";
import {message} from "@app/util/i18n/numeral-messages";
import SvgDownload from "@app/components/svg/SvgDownload.vue";
import { isMobile } from 'mobile-device-detect';

export default {
  name: "SigningPage",
  components: {SvgDownload, BankLogo, SiteLoading, YoButton, DocumentWrapper},
  filters: {
    localeSum,
    formatDate(value) {
      return format (new Date(value), 'dd.MM.yyyy');
    }
  },
  computed: {

    bid() {
      return {
        id: this.bidInfo.id,
      }
    },

    isMultiBank() {
      return this.bidInfo.bankSlugs.length > 1;
    },

    hasDocuments() {
      return !_.isEmpty(this.documentList);
    },

    hasErrors() {
      return this.errors.length > 0;
    },

    errorsString() {
      return this.errors.join('; ');
    },

    showBanksList() {
      return this.isMultiBank;
    },

    banksList() {
      return this.bidInfo.bankSlugs
        .map(slug => getBankName(slug))
        .join(', ');
    },

    bulkDownloadUrl() {
      const query = qs.stringify({bidId: this.bid.id, t: Date.now()});
      return ApiDocumentsService.makeDownloadUrlFromEndpoint(`client/signing/documents/download-all?${query}`);
    },

    isCertificateMatchingOn() {
      return this.bidInfo.settings?.disable_certificate_validation === false;
    },

    filteredDocumentList() {
      const result = [];
      for(const document of this.documentList) {
          if (this.uniqueDocumentNames.includes(document.name)) {
              result.push(document);
          } else if (result.find(item => item.name === document.name) === undefined) {
              result.push(document);
          }
      }
      return result;
    },

    shouldRenderDocumentsList() {
      return !isMobile;
    },

    shouldRenderAdditionalButtonsRow() {
      return !isMobile;
    },

  },
  data() {
    return {
      ContractTypeEnum,
      dataLoaded: false,
      bidInfo: {},
      documentList: [],
      errors: [],
      ecp: new Ecp(),
      matchingCertificates: [],
      BidStatusEnum,
      signedDocuments: [],
      // Документы, которые отображаются отдельно для каждой заявки
      uniqueDocumentNames: ['doc_anketa', 'doc_credit_history_consent'],
    }
  },
  created() {
    this.$store.commit('setShowMenu', false);

    (async () => {
      await this.loadBidInfo();
      await this.loadDocumentsList();
      await this.ecp.initPlugin();
      await this.checkCertificates(this.ecp.getCertificates());
    })()
      .catch(e => {
        const status = e?.response?.status;
        if (status === 403) {
          this.addError(e.response?.data?.data?.message || 'Нет доступа');
        } else if (status === 400) {
          for (const error of (getBackendValidationErrorsPlain(e.response?.data?.errors || []))) {
            this.addError(error);
          }
        }
        console.error(e);
      })
      .finally(() => this.dataLoaded = true);

    this.prepareEcpEvents();
  },
  methods: {
    message,
    getBankName,
    loadBidInfo() {
      return ApiClientSigningService.getBidInfo()
        .then(({info}) => {
          this.bidInfo = info;
        });
    },

    loadDocumentsList() {
      return ApiClientSigningService.getSigningDocumentsList()
        .then(data => {
          this.documentList = data.package;
        })
    },

    async checkCertificates(certificates) {
      if (!this.isCertificateMatchingOn) {
        return Promise.resolve();
      }

      const principal = this.bidInfo.principal;
      const signer = this.bidInfo.signer;

      // todo: для тестирования
      certificates = certificates.concat(JSON.parse(window.localStorage.certificates || '[]'));

      const signerDTO = new SignerDTO({
        companyInn: principal.inn,
        companyShortName: principal.short_name,
        companyFullName: principal.full_name,
        signerInn: signer.inn,
        signerFio: `${signer.last_name} ${signer.first_name} ${signer.middle_name}`,
        signerPosition: signer.position,
      });

      for (const certificate of certificates) {
        const certificateDTO = new CertificateDTO(certificate);
        try {
          if (CertificateService.certificateIsMatchingSigner(signerDTO, certificateDTO)) {
            this.matchingCertificates.push(certificate);
          }
        } catch (e) {
          console.error(e, certificate);
        }
      }

      if (this.matchingCertificates.length === 0) {
        this.errors.push('Не найдено сертификатов, соотвествующих данным подписанта заявки');
        return Promise.reject();
      }

      return Promise.resolve();
    },

    addError(message) {
      this.errors.push(message);
    },

    async signAndPassToBank() {
      this.$loader.show();
      try {
        const data = await this.signDocuments();
        data.bankSlugs = this.bidInfo.bankSlugs;

        await ApiClientSigningService.applySignature(data);

        await this.$router.push({
          name: 'client-success-signing',
          params: {
            bankSlugs: this.bidInfo.bankSlugs,
            principalName: this.bidInfo.principal.short_name || this.bidInfo.principal.full_name,
          }
        });
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },

    async signDocuments() {
      const certificate = this.ecp.getSelectedCertificate();
      const documents = await ApiClientSigningService.getHashedSigningDocumentsList();

      this.signedDocuments = [];
      for (const document of documents) {
        const hashType = HashTypeEnum.from(document.hashType);
        if (hashType.equals(HashTypeEnum.HASH_ECP)) {
          document.signature = await this.ecp.signHash(certificate.thumbprint, document.ecpHash);
        } else {
          document.signature = await this.ecp.sign(certificate.thumbprint, document.ecpHash);
        }
        this.signedDocuments.push(document);
      }

      return {certificate, documents};
    },

    async chooseCertificate() {
      this.$loader.show();
      await this.ecp.showCertificates();
      this.$loader.hide();
    },

    confirmSign() {
      confirmModal.show({
        title: 'Подписание',
        message: 'Подписать документы?',
        confirmHandler: () => {
          confirmModal.hide();
          this.chooseCertificate();
        }
      })
    },

    prepareEcpEvents() {
      this.ecp.getEcpListComponent().$on('sign', this.signAndPassToBank);
    },

    async logout() {
      //await AuthorizationService.logout();
      //await logout();
      await this.$router.push({name: 'login-page'});
    },

    getDocumentIconClass(document) {
      if (this.isDocumentSigned(document)) {
        return 'file file__icon file__icon--signed';
      }
      return 'file file__icon file__icon--not-signed';
    },

    isDocumentSigned(document) {
      return this.signedDocuments
        .find(documentItem => documentItem.name === document.name && documentItem.bidId === document.bidId) !== undefined;
    },

  },
}
</script>
<style lang="scss" scoped>
::v-deep .site-loader {
  position: absolute;
}

.signing-page {
  h2 {
    font-size: revert;
    font-weight: revert;
  }

  .logo-container {
    display: flex;
    justify-content: center;

    .yofin-logo {
      margin-bottom: 0;
      width: 200px;
      height: 66px;
      //background-image: url($API_HOST + "/api/v1/logo/light-theme");
      background-repeat: no-repeat;
      background-position: center;
      background-size: contain;
    }
  }

  .banks-list {
    img + img {
      margin-left: 1em;
    }
  }

  .bid-info {
    display: flex;
    justify-content: center;

    .table {
      width: auto;

      .table-cell {
        padding: 2em;
      }
    }
  }

  .bottom-block {
    text-align: center;
    & .help-title {
      font-size: 1.2em;
    }
    & .phone-number {
      font-size: 3em;
      line-height: 1.3em;
      color: rgb(var(--color-yellow-300));
      font-weight: 500;
    }
  }
}
</style>
