<template>
  <modal ref="singleOrganization" :click-outside="false" :historyMode="false" size="full">
    <template v-slot:title>
      {{ organization.id ? `Редактирование организации "${organization.title}"` : 'Создание новой организации' }}
    </template>
    <template v-slot:body>
      <div>
        <div class="row form-group">
          <div class="col-3 mt-4 p-0">
            <company-search v-model="organization.inn" @update="companyOnChange" :label="null" placeholder="Укажите ИНН"/>
          </div>
          <template v-if="!!organization.inn">
            <div class="col-3 mt-4">
              <yo-input v-model="organization.kpp" label="КПП"/>
            </div>
            <div class="col-3 mt-4">
              <yo-input v-model="organization.ogrn" label="ОГРН"/>
            </div>
            <div class="col-3 mt-4">
              <yo-select v-model="organization.vat" :list="vatList" class="col-span-2" label="Размер НДС" option-key="title" value-key="value"/>
            </div>
            <div class="col-4 mt-4">
              <yo-input v-model="organization.fullName" label="Полное наименование"/>
            </div>
            <div class="col-4 mt-4">
              <yo-input v-model="organization.title" label="Наименование в списке"/>
            </div>
            <div class="col-4 mt-4">
              <yo-input v-model="organization.shortName" label="Краткое наименование"/>
            </div>
            <div class="col-12 mt-4 mb-4">
              <yo-input v-model="organization.address" label="Адрес"/>
              <address-data v-model="organization.addressData" @change="addressDataOnChange"/>
            </div>
            <div class="col-6 mt-4">
              <yo-input v-model="organization.contactEmail" label="Email"/>
            </div>
            <div class="col-6 mt-4">
              <yo-input v-model="organization.contactPhone" label="Телефон"/>
            </div>
            <div class="col-3 mt-4">
              <yo-input v-model="organization.bankBik" label="БИК" @change="loadBankByBik"/>
            </div>
            <div class="col-3 mt-4">
              <yo-input v-model="organization.bankAccountNumber" label="Расчетный счет"/>
            </div>
            <div class="col-3 mt-4">
              <yo-input v-model="organization.bankName" :disabled="true" label="Банк"/>
            </div>
            <div class="col-3 mt-4">
              <yo-input v-model="organization.bankCorrespondentAccount" :disabled="true" label="Корреспондентский счет"/>
            </div>
            <div class="col-12 mt-4">
              <h2 class="mt-4 font-bold">Данные подписанта</h2>
            </div>
            <template v-if="organization.director.type === FounderType.PERSON.id">
              <div class="col-4 mt-4">
                <yo-input v-model="organization.director.person.lastName" label="Фамилия"/>
              </div>
              <div class="col-4 mt-4">
                <yo-input v-model="organization.director.person.firstName" label="Имя"/>
              </div>
              <div class="col-4 mt-4">
                <yo-input v-model="organization.director.person.middleName" label="Отчество"/>
              </div>
              <div class="col-4 mt-4">
                <yo-input v-model="organization.director.person.inn" label="ИНН"/>
              </div>
            </template>
            <div class="col-4 mt-4">
              <yo-input v-model="organization.director.position" label="Должность"/>
            </div>
            <div class="col-4 mt-4">
              <yo-input
                v-model="organization.director.powerDocument"
                label="Документ, подтверждающий полномочия"
              />
            </div>
            <div class="col-12 mt-4">
              <h2 class="mt-4 font-bold">Данные главного бухгалтера</h2>
            </div>
            <div class="col-3 mt-4">
              <yo-input v-model="organization.accountant.lastName" label="Фамилия"/>
            </div>
            <div class="col-3 mt-4">
              <yo-input v-model="organization.accountant.firstName" label="Имя"/>
            </div>
            <div class="col-3 mt-4">
              <yo-input v-model="organization.accountant.middleName" label="Отчество"/>
            </div>
            <div class="col-3 mt-4">
              <yo-input v-model="organization.accountant.position" label="Должность"/>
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
import {isIp} from "@app/util/helper";
import ApiOrganizationService from "@/js/api/Directories/OrganizationService";
import {DealProfileType} from "@app/modules/CRM/Enum/EnumList";
import CompanySearch from "@app/components/InnSearch/CompanySearch.vue";
import {FounderType} from "@/js/api/Enums/EnumList";
import AddressData from "@app/components/Address/AddressData.vue";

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
      FounderType,
      organization: {
        id: null,
        inn: null,
        accountant: {
          firstName: null,
          lastName: null,
          middleName: null,
          position: null,
        }
      },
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
    if (!this.value.id) {
      return;
    }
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
  components: {AddressData, CompanySearch, YoSelect, Modal},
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
    companyOnChange(value) {
      this.organization = {
        ...this.organization,
        ...value,
        id: this.organization.id,
        title: value.shortName
      };
    },
    addressDataOnChange(value) {
      this.organization.addressData = { ...value };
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
