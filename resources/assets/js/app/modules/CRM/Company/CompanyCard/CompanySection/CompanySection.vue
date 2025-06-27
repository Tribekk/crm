<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400 flex items-center">ИНН</div>
      <div class="col-span-2">
        <inn-input
          v-model="company.entity.inn"
          disabled
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Наименование</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.shortName"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Полное наименование</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.fullName"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">{{ isIp ? 'ОГРНИП' : 'ОГРН' }}</div>
      <div class="col-span-2">
        <ogrn-input
          v-model="company.entity.ogrn"
          disabled
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Адрес регистрации</div>
      <div class="col-span-2 relative">
        <yo-input
          v-model="company.entity.address"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Дата регистрации</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="company.entity.registrationDate"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Телефон</div>
      <div class="col-span-2">
        <phone-input
          v-model="company.entity.contactPhone"
          :disabled="!hasCompany"
          placeholder="Введите номер телефона"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Email</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.contactEmail"
          :disabled="!hasCompany"
          placeholder="Введите email"
          type="email"
        />
      </div>
    </div>
    <!-- Расчетный счет -->
    <bank-account-section/>
    <!-- Директор -->
    <director-section v-if="!isNewCompany"/>
    <!-- Учредители -->
    <founders-section v-if="!isNewCompany"/>
    <!-- Контактные данные -->
    <contacts-section v-if="!isNewCompany"/>
  </div>
</template>
<script>

import {mapGetters} from "vuex";
import {isIp} from "@app/util/helper";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import ContactsSection from "@app/modules/CRM/Company/CompanyCard/CompanySection/ContactsSection.vue";
import BankAccountSection from "@app/modules/CRM/Company/CompanyCard/CompanySection/BankAccountSection.vue";
import DirectorSection from "@app/modules/CRM/Company/CompanyCard/CompanySection/DirectorSection.vue";
import FoundersSection from "@app/modules/CRM/Company/CompanyCard/CompanySection/FoundersSection.vue";

export default {
  name: "CompanySection",
  components: {FoundersSection, DirectorSection, BankAccountSection, ContactsSection, YoDatePicker},
  data() {
    return {

    };
  },
  computed: {
    ...mapGetters({
      company: 'company/company',
      duplicate: 'company/duplicate',
    }),
    isIp() {
      return isIp(this.company.entity.inn)
    },
    hasCompany() {
      return !this.duplicate
        && this.company.entity.inn
        && this.company.entity.ogrn;
    },
    isNewCompany() {
      return this.$route.name === 'crm-new-company'
    },
  },
  methods: {

  },
}
</script>
