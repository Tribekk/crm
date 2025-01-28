<template>
  <modal ref="singleOrganization" :historyMode="false" :click-outside="false" size="full">
    <template v-slot:title>
      {{ organization.id ? `Редактирование организации "${organization.title}"` : 'Создание новой организации' }}
    </template>
    <template v-slot:body>
      <div class="row form-group">
        <div :class="{'col-3':!!organization.inn,'col-12':!organization.inn}" class="mt-4">
          <yo-inn label="ИНН" v-model="organization.inn" @change="searchCompany(organization.inn)"/>
        </div>
        <template v-if="!!organization.inn">
          <div class="col-3 mt-4">
            <yo-input
              label="КПП"
              v-model="organization.kpp"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              label="ОГРН"
              v-model="organization.ogrn"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-select
              label="Размер НДС"
              v-model="organization.vat"
              :list="vatList"
              value-key="value"
              option-key="title"
              class="col-span-2"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-select
              v-if="companiesList.length > 1"
              v-model="organization.brokerId"
              :list="companiesList"
              value-key="id"
              option-key="title"
              class="col-span-2"
              @change="selectCompanyChange"
            />
            <yo-input
              label="Полное наименование"
              v-else
              v-model="organization.fullName"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              label="Наименование в списке"
              v-model="organization.title"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              label="Краткое наименование"
              v-model="organization.shortName"
            />
          </div>
          <div class="col-8 mt-4">
            <yo-input
              label="Адрес"
              v-model="organization.address"
            />
          </div>
          <div class="col-2 mt-4">
            <yo-input
              label="Email"
              v-model="organization.contactEmail"
            />
          </div>
          <div class="col-2 mt-4">
            <yo-input
              label="Телефон"
              v-model="organization.contactPhone"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              label="БИК"
              v-model="organization.bankBik"
              @change="loadBankByBik"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              label="Расчетный счет"
              v-model="organization.bankAccountNumber"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              label="Банк"
              v-model="organization.bankName"
              :disabled="true"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              label="Корреспондентский счет"
              v-model="organization.bankCorrespondentAccount"
              :disabled="true"
            />
          </div>
          <div class="col-12 mt-4">
            <h2 class="mt-4 font-bold">Данные подписанта</h2>
          </div>
          <div class="col-4 mt-4">
            <yo-input
              label="Фамилия"
              v-model="organization.directorLastName"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              label="Имя"
              v-model="organization.directorFirstName"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              label="Отчество"
              v-model="organization.directorMiddleName"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              label="ИНН"
              v-model="organization.directorInn"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              label="Должность"
              v-model="organization.directorPosition"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              label="Документ, подтверждающий полномочия"
              v-model="organization.directorPowerDocument"
            />
          </div>
          <div class="col-12 mt-4">
            <h2 class="mt-4 font-bold">Данные главного бухгалтера</h2>
          </div>
          <div class="col-3 mt-4">
            <yo-input
              label="Фамилия"
              v-model="organization.accountantLastName"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              label="Имя"
              v-model="organization.accountantFirstName"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              label="Отчество"
              v-model="organization.accountantMiddleName"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              label="Должность"
              v-model="organization.accountantPosition"
            />
          </div>
        </template>
      </div>
    </template>
    <template v-slot:footer>
      <button @click="hide" class="btn _sm _primary">Отменить</button>
      <button @click="save" :disabled="!organization.title" class="btn _sm btn-primary ml-2">
        {{ organization.id ? 'Сохранить' : 'Создать' }}
      </button>
    </template>
  </modal>
</template>
<script>

import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import {isIp} from "@app/util/helper";
import ApiOrganizationService from "@/js/api/Directories/OrganizationService";

export default {
  name: "SingleOrganization",
  props: {
    value: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      organization: {id: null},
      companies: [],
      vatList: [
        {value: 0, title: 'Без НДС'},
        {value: 5, title: '5%'},
        {value: 7, title: '7%'},
        {value: 10, title: '10%'},
        {value: 20, title: '20%'},
      ],
    }
  },
  mounted() {
    this.organization = {...this.value};
  },
  computed: {
    companiesList() {
      return this.companies.map(company => {
        const ogrnLabel = isIp(company.inn) ? 'ОГРНИП' : 'ОГРН';
        return {
          id: company.id,
          title: company.short_name + (company.ogrn ? ` (${ogrnLabel} ${company.ogrn})` : ''),
        }
      });
    },
  },
  components: {YoSelect, Modal},
  methods: {
    show() {
      this.$refs.singleOrganization.show();
    },
    hide() {
      this.$refs.singleOrganization.hide();
    },
    save() {
      if (this.organization.id) {
        ApiOrganizationService.update(this.organization.id, this.organization).then(() => this.$emit('update')).finally(() => this.hide())
        return
      }
      ApiOrganizationService.create(this.organization).then(() => this.$emit('update')).finally(() => this.hide())
    },
    async searchCompany(inn) {
      this.companies = [];
      this.clearCompany();
      if (!inn) {
        return
      }

      this.$loader.show();
      this.companies = await BrokerCompanyService.find(inn);
      this.$loader.hide();

      if (this.companies.length === 0) {
        return
      }
      this.setOrganization(this.companies[0]);
    },
    setOrganization(company) {
      this.organization = {
        ...this.organization,
        brokerId: company.id,
        title: company.short_name ?? company.full_name,
        ogrn: company.ogrn,
        kpp: company.kpp,
        fullName: company.full_name ?? company.short_name,
        shortName: company.short_name ?? company.full_name,
        address: company.address?.str ?? null,
      }
      this.searchDirector();
    },
    async searchDirector() {
      if (!this.organization.brokerId) return
      this.$loader.show();
      const directors = await BrokerCompanyService.directors(this.organization.brokerId);
      this.organization = {
        ...this.organization,
        directorFirstName: directors[0]?.person?.first_name ?? null,
        directorLastName: directors[0]?.person?.last_name ?? null,
        directorMiddleName: directors[0]?.person?.middle_name ?? null,
        directorInn: directors[0]?.person?.inn ?? null,
        directorPosition: directors[0]?.position ?? null,
        directorPowerDocument: 'Устав',
      }
      this.$loader.hide();
    },
    loadBankByBik() {
      this.organization = {
        ...this.organization,
        bankName: null,
        bankCorrespondentAccount: null,
      }
      this.$loader.show();
      this.$server.get('/bik/load?bik=' + this.organization.bankBik).then(response => {
        this.organization = {
          ...this.organization,
          bankName: response.data.data.name,
          bankCorrespondentAccount: response.data.data.ks,
        }
      }).finally(() => this.$loader.hide());
    },
    clearCompany() {
      this.organization = {
        id: this.value.id,
        inn: this.organization.inn,
      };
    },
    selectCompanyChange() {
      const company = this.companies.find(c => c.id === this.organization.brokerId);
      this.setOrganization(company);
    },
  },
  watch: {
    'value.id': function () {
      this.organization = {...this.value};
    },
  },
}
</script>
