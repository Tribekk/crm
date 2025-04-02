<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">ИНН</div>
      <div class="col-span-2">
        <inn-input
          v-model="company.entity.inn"
          disabled
        />
      </div>
      <div class="col-span-1 text-gray-400">Наименование</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.shortName"
        />
      </div>
      <div class="col-span-1 text-gray-400">Полное наименование</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.fullName"
        />
      </div>
      <div class="col-span-1 text-gray-400">{{ isIp ? 'ОГРНИП' : 'ОГРН' }}</div>
      <div class="col-span-2">
        <ogrn-input
          v-model="company.entity.ogrn"
          disabled
        />
      </div>
      <div class="col-span-1 text-gray-400">Адрес регистрации</div>
      <div class="col-span-2 relative">
        <yo-input
          v-model="company.entity.address"
        />
      </div>
      <div class="col-span-1 text-gray-400">Дата регистрации</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="company.entity.registrationDate"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
        />
      </div>
      <div class="col-span-1 text-gray-400">Телефон</div>
      <div class="col-span-2">
        <phone-input
          v-model="company.entity.contactPhone"
          :disabled="!hasCompany"
          placeholder="Введите номер телефона"
        />
      </div>
      <div class="col-span-1 text-gray-400">Email</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.contactEmail"
          :disabled="!hasCompany"
          placeholder="Введите email"
          type="email"
        />
      </div>
    </div>
    <!-- Контактные данные -->
    <contacts-section v-if="!isNewCompany"/>
  </div>
</template>
<script>

import {mapGetters} from "vuex";
import {isIp} from "@app/util/helper";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import ContactsSection from "@app/modules/CRM/Company/CompanyCard/CompanySection/ContactsSection.vue";

export default {
  name: "CompanySection",
  components: {ContactsSection, YoDatePicker},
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
