<template>
  <div>
    <div class="box p-5 mt-5">
      <div class="w-100">
        <div class="row form-group">
          <div :class="{'col-4':!!entity.inn,'col-12':!entity.inn}" class="mt-4">
            <inn-input v-model="entity.inn" label="ИНН" @change="searchCompany(entity.inn)"/>
          </div>
          <template v-if="!!entity.inn">
            <div class="col-4 mt-4">
              <yo-input
                v-model="entity.kpp"
                label="КПП"
              />
            </div>
            <div class="col-4 mt-4">
              <yo-input
                v-model="entity.ogrn"
                label="ОГРН"
              />
            </div>
            <div class="col-6 mt-4">
              <yo-select
                v-if="companiesList.length > 1"
                v-model="entity.brokerId"
                :list="companiesList"
                class="col-span-2"
                option-key="title"
                value-key="id"
                @change="selectCompanyChange"
              />
              <yo-input
                v-else
                v-model="entity.fullName"
                label="Полное наименование"
              />
            </div>
            <div class="col-6 mt-4">
              <yo-input
                v-model="entity.shortName"
                label="Краткое наименование"
              />
            </div>
            <div class="col-8 mt-4">
              <yo-input
                v-model="entity.address"
                label="Адрес"
              />
            </div>
            <div class="col-2 mt-4">
              <yo-input
                v-model="entity.contactEmail"
                label="Email"
              />
            </div>
            <div class="col-2 mt-4">
              <yo-input
                v-model="entity.contactPhone"
                label="Телефон"
              />
            </div>
            <div class="col-3 mt-4">
              <yo-input
                v-model="entity.bankBik"
                label="БИК"
                @change="loadBankByBik"
              />
            </div>
            <div class="col-3 mt-4">
              <yo-input
                v-model="entity.bankAccountNumber"
                label="Расчетный счет"
              />
            </div>
            <div class="col-3 mt-4">
              <yo-input
                v-model="entity.bankName"
                :disabled="true"
                label="Банк"
              />
            </div>
            <div class="col-3 mt-4">
              <yo-input
                v-model="entity.bankCorrespondentAccount"
                :disabled="true"
                label="Корреспондентский счет"
              />
            </div>
            <div class="col-12 mt-4">
              <h2 class="mt-4 font-bold">Данные подписанта</h2>
            </div>
            <div class="col-4 mt-4">
              <yo-input
                v-model="entity.directorLastName"
                label="Фамилия"
              />
            </div>
            <div class="col-4 mt-4">
              <yo-input
                v-model="entity.directorFirstName"
                label="Имя"
              />
            </div>
            <div class="col-4 mt-4">
              <yo-input
                v-model="entity.directorMiddleName"
                label="Отчество"
              />
            </div>
            <div class="col-4 mt-4">
              <yo-input
                v-model="entity.directorInn"
                label="ИНН"
              />
            </div>
            <div class="col-4 mt-4">
              <yo-input
                v-model="entity.directorPosition"
                label="Должность"
              />
            </div>
            <div class="col-4 mt-4">
              <yo-input
                v-model="entity.directorPowerDocument"
                label="Документ, подтверждающий полномочия"
              />
            </div>
          </template>
        </div>
      </div>
    </div>
    <div v-if="isEditable" class="flex gap-2 mt-4 justify-end">
      <button class="btn btn-primary" @click="save">Сохранить</button>
      <button class="btn" @click="reset">Отмена</button>
    </div>
  </div>
</template>

<script>
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {isIp} from "@app/util/helper";
import ApiUserService from "@/js/api/UserService";

export default {
  name: "Entity",
  components: {YoSelect},
  props: ['user'],
  data() {
    return {
      companies: [],
      entity: {},
      originEntity: {},
    };
  },
  created() {
    this.init();
  },
  computed: {
    isEditable() {
      return this.$store.getters['user/hasPermission'](['user.write'])
    },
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
  methods: {
    init() {
      this.entity = {
        id: null,
        inn: null,
        contactPhone: this.user.phone,
        contactEmail: this.user.email,
        ...this.user.entity
      };
      this.originEntity = {...this.entity};
    },
    onUpdate(user) {
      this.$emit('update', user);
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
    setOrganization(entity) {
      this.entity = {
        ...this.entity,
        contactPhone: this.user.phone,
        contactEmail: this.user.email,
        brokerId: entity.id,
        title: entity.short_name ?? entity.full_name,
        ogrn: entity.ogrn,
        kpp: entity.kpp,
        fullName: entity.full_name ?? entity.short_name,
        shortName: entity.short_name ?? entity.full_name,
        address: entity.address?.str ?? null,
      }
      this.searchDirector();
    },
    async searchDirector() {
      if (!this.entity.brokerId) return
      this.$loader.show();
      const directors = await BrokerCompanyService.directors(this.entity.brokerId);
      this.entity = {
        ...this.entity,
        directorFirstName: directors[0]?.person?.first_name ?? null,
        directorLastName: directors[0]?.person?.last_name ?? null,
        directorMiddleName: directors[0]?.person?.middle_name ?? null,
        directorInn: directors[0]?.person?.inn ?? null,
        directorPosition: directors[0]?.position ?? null,
        directorPowerDocument: 'Устав',
      }
      this.$loader.hide();
    },
    clearCompany() {
      this.entity = {
        id: this.entity.id,
        inn: this.entity.inn,
      };
    },
    selectCompanyChange() {
      const entity = this.companies.find(c => c.id === this.entity.brokerId);
      this.setOrganization(entity);
    },
    loadBankByBik() {
      this.entity = {
        ...this.entity,
        bankName: null,
        bankCorrespondentAccount: null,
      }
      this.$loader.show();
      this.$server.get('/bik/load?bik=' + this.entity.bankBik).then(response => {
        this.entity = {
          ...this.entity,
          bankName: response.data.data.name,
          bankCorrespondentAccount: response.data.data.ks,
        }
      }).finally(() => this.$loader.hide());
    },
    async save() {
      this.$loader.show();
      try {
        const result = await ApiUserService.updateEntity(this.user.id, this.entity);
        this.onUpdate(result);
        this.originEntity = {...this.entity};
        this.$toast.success('Данные сохранены')
        await this.userSave();
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },
    async userSave() {
      const user = { ...this.user };
      if (!user.lastName) {
        user.lastName = this.entity.directorLastName;
      }
      if (!user.firstName) {
        user.firstName = this.entity.directorFirstName;
      }
      if (!user.middleName) {
        user.middleName = this.entity.directorMiddleName;
      }
      if (!user.phone) {
        user.phone = this.entity.contactPhone;
      }
      await ApiUserService.update(this.user.id, user);
      this.onUpdate(user);
    },
    reset() {
      this.entity = {...this.originEntity};
    },
  },
  watch: {
    'user.id': function () {
      this.init();
    },
  },
}
</script>

<style scoped>

</style>
