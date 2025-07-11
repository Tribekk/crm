<template>
  <modal ref="singleOrganization" :click-outside="false" :historyMode="false" size="full">
    <template v-slot:title>
      {{ organization.id ? `Редактирование организации "${organization.title}"` : 'Создание новой организации' }}
    </template>
    <template v-slot:body>
      <div class="row form-group">
        <div :class="{'col-3':!!organization.inn,'col-12':!organization.inn}" class="mt-4">
          <inn-input v-model="organization.inn" label="ИНН" @change="searchCompany(organization.inn)"/>
        </div>
        <template v-if="!!organization.inn">
          <div class="col-3 mt-4">
            <yo-input
              v-model="organization.kpp"
              label="КПП"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              v-model="organization.ogrn"
              label="ОГРН"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-select
              v-model="organization.vat"
              :list="vatList"
              class="col-span-2"
              label="Размер НДС"
              option-key="title"
              value-key="value"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-select
              v-if="companiesList.length > 1"
              v-model="organization.brokerId"
              :list="companiesList"
              class="col-span-2"
              option-key="title"
              value-key="id"
              @change="selectCompanyChange"
            />
            <yo-input
              v-else
              v-model="organization.fullName"
              label="Полное наименование"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              v-model="organization.title"
              label="Наименование в списке"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              v-model="organization.shortName"
              label="Краткое наименование"
            />
          </div>
          <div class="col-8 mt-4">
            <yo-input
              v-model="organization.address"
              label="Адрес"
            />
          </div>
          <div class="col-2 mt-4">
            <yo-input
              v-model="organization.contactEmail"
              label="Email"
            />
          </div>
          <div class="col-2 mt-4">
            <yo-input
              v-model="organization.contactPhone"
              label="Телефон"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              v-model="organization.bankBik"
              label="БИК"
              @change="loadBankByBik"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              v-model="organization.bankAccountNumber"
              label="Расчетный счет"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              v-model="organization.bankName"
              :disabled="true"
              label="Банк"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              v-model="organization.bankCorrespondentAccount"
              :disabled="true"
              label="Корреспондентский счет"
            />
          </div>
          <div class="col-12 mt-4">
            <h2 class="mt-4 font-bold">Данные подписанта</h2>
          </div>
          <div class="col-4 mt-4">
            <yo-input
              v-model="organization.directorLastName"
              label="Фамилия"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              v-model="organization.directorFirstName"
              label="Имя"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              v-model="organization.directorMiddleName"
              label="Отчество"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              v-model="organization.directorInn"
              label="ИНН"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              v-model="organization.directorPosition"
              label="Должность"
            />
          </div>
          <div class="col-4 mt-4">
            <yo-input
              v-model="organization.directorPowerDocument"
              label="Документ, подтверждающий полномочия"
            />
          </div>
          <div class="col-12 mt-4">
            <h2 class="mt-4 font-bold">Данные главного бухгалтера</h2>
          </div>
          <div class="col-3 mt-4">
            <yo-input
              v-model="organization.accountantLastName"
              label="Фамилия"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              v-model="organization.accountantFirstName"
              label="Имя"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              v-model="organization.accountantMiddleName"
              label="Отчество"
            />
          </div>
          <div class="col-3 mt-4">
            <yo-input
              v-model="organization.accountantPosition"
              label="Должность"
            />
          </div>
          <div class="col-12 mt-4">
            <h2 class="mt-4 font-bold">ЛК выдачи</h2>
          </div>
          <div class="col-12 mt-4 flex items-center">
            <div
              v-for="type in dealProfileTypes"
              :key="`type-${type.id}`"
              class="mt-2 mr-4 flex items-center"
            >
              <input
                :id="`type-${type.id}`"
                v-model="organization.profileTypes"
                :value="type.id"
                class="switch"
                type="checkbox"
              >
              <label :for="`type-${type.id}`">{{ type.title }}</label>
            </div>
          </div>
        </template>
      </div>
    </template>
    <template v-slot:footer>
      <button class="btn _sm _primary" @click="hide">Отменить</button>
      <button :disabled="!organization.title" class="btn _sm btn-primary ml-2" @click="save">
        {{ organization.id ? 'Сохранить' : 'Создать' }}
      </button>
    </template>
  </modal>
</template>
<script>

import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import {isIp} from "@app/util/helper";
import ApiOrganizationService from "@/js/api/Directories/OrganizationService";
import {DealProfileType} from "@app/modules/CRM/Enum/EnumList";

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
      dealProfileTypes: Object.values(DealProfileType)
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
    // TODO: INN UPDATE
    async searchCompany(inn) {
      this.companies = [];
      this.clearCompany();
      if (!inn) {
        return
      }

      this.$loader.show()
      this.companies = await BrokerCompanyService.find(inn);
      this.$loader.hide()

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
        address: company.address ?? null,
      }
      this.searchDirector();
    },
    async searchDirector() {
      if (!this.organization.brokerId) return
      this.$loader.show()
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
      this.$loader.hide()
    },
    loadBankByBik() {
      this.organization = {
        ...this.organization,
        bankName: null,
        bankCorrespondentAccount: null,
      }
      this.$loader.show()
      this.$server.get('/bank/search/' + this.organization.bankBik).then(response => {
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
