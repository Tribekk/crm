<template>
  <div class="p-4 mt-2 grid grid-cols-3 gap-2">
    <div class="text-xl text-gray-400 col-span-3">
      Компания
    </div>
    <div class="col-span-1 text-gray-400">ИНН</div>
    <div class="col-span-2">
      <yo-inn
        v-model="company.inn"
        placeholder="Введите ИНН"
        @change="searchCompany(company.inn)"
      />
    </div>
    <div class="col-span-1 text-gray-400">Наименование</div>
    <div class="col-span-2 relative">
      <yo-select
        v-if="companies.length > 1"
        v-model="company.id"
        :list="companies"
        class="col-span-2"
        option-key="title"
        value-key="id"
        @change="selectCompanyChange"
      />
      <yo-input
        v-else
        v-model="company.fullName"
        :disabled="true"
      />
    </div>

    <div class="col-span-1 text-gray-400">ОГРН</div>
    <div class="col-span-2">
      <yo-ogrn
        v-model="company.ogrn"
        disabled
      />
    </div>
    <div class="col-span-1 text-gray-400">Раб. тел</div>
    <div class="col-span-2">
      <yo-phone
        v-model="company.contactPhone"
        placeholder="Введите номер телефона"
      />
    </div>
    <div class="col-span-1 text-gray-400">Email</div>
    <div class="col-span-2">
      <yo-input
        v-model="company.contactEmail"
        placeholder="Введите email"
        type="email"
      />
    </div>
    <div class="col-span-1 text-gray-400">Веб сайт</div>
    <div class="col-span-2">
      <yo-input
        v-model="company.contactSite"
        placeholder="Введите сайт"
      />
    </div>
  </div>
</template>

<script>
import YoInput from "@app/components/_ui/YoInput.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoOgrn from "@app/components/_ui/Specific/YoOgrn.vue";
import CrmCompanyService from "@/js/api/CRM/CrmCompanyService";
import {isIp} from "@app/util/helper";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";

export default {
  name: "SearchCompany",

  components: {YoOgrn, YoSelect, YoInput},

  data() {
    return {
      companies: [],
      company: {
        id: null,
        inn: null,
        ogrn: null,
        fullName: null,
        contactPhone: null,
        contactEmail: null,
        contactSite: null,
        director: {}
      },
    };
  },

  props: {
    value: {
      type: Object,
      default: () => {
        return {
          id: null,
          entity: {
            inn: null,
            ogrn: null,
            fullName: null,
            contactPhone: null,
            contactEmail: null,
            contactSite: null,
            director: {},
          }
        }
      }
    },
  },

  mounted() {
    this.company = {...this.value}
  },

  methods: {
    async searchCompany(inn) {
      this.companies = [];
      this.clearCompany();
      if (!inn) {
        return
      }
      this.$loader.show();
      await this.crmSearch(inn);
      await this.brokerSearch(inn);
      this.$loader.hide();

      if (this.companies.length === 0) {
        return
      }
      this.company = {
        ...this.company,
        id: this.companies[0].id,
        ogrn: this.companies[0].ogrn,
        fullName: this.companies[0].full_name,
        director: this.companies[0].director ?? {},
      }
    },
    async crmSearch(inn) {
      const result = await CrmCompanyService.searchCompanies(inn);
      this.companies = Object.values(result).map(company => {
        const ogrnLabel = isIp(inn) ? 'ОГРНИП' : 'ОГРН';
        return {
          id: company.id,
          title: company.entity.fullName
            + (company.entity.ogrn ? ` (${ogrnLabel} ${company.entity.ogrn})` : ''),
          full_name: company.entity.fullName,
          ogrn: company.entity.ogrn,
          director: {
            firstName: company.entity.director.first_name ?? null,
            lastName: company.entity.director.last_name ?? null,
            middleName: company.entity.director.middle_name ?? null,
            position: company.entity.director.position ?? null,
            powerDocument: 'Устав',
          },
          source: 'crm',
        }
      });
    },
    async brokerSearch(inn) {
      const result = await BrokerCompanyService.find(inn);
      this.companies = this.companies.concat(Object.values(result).map(company => {
        const ogrnLabel = isIp(inn) ? 'ОГРНИП' : 'ОГРН';
        return {
          id: company.id,
          title: company.short_name
            + (company.ogrn ? ` (${ogrnLabel} ${company.ogrn})` : ''),
          full_name: company.full_name ?? company.short_name,
          ogrn: company.ogrn,
          director: {},
          source: 'broker',
        }
      }));
    },
    async selectCompanyChange() {
      const company = this.companies.find(c => c.id === this.company.id);
      this.company = {
        ...this.company,
        id: company.id,
        ogrn: company.ogrn,
        fullName: company.full_name,
        director: company.director,
      }
      if (!company.director && company.source === 'broker' && !!company.id) {
        this.$loader.show();
        const directors = await BrokerCompanyService.directors(company.id);
        this.company = {
          ...this.company,
          director: {
            firstName: directors[0]?.person?.first_name ?? null,
            lastName: directors[0]?.person?.last_name ?? null,
            middleName: directors[0]?.person?.middle_name ?? null,
            position: directors[0]?.position ?? null,
            powerDocument: 'Устав',
          },
        }
        this.$loader.hide();
      }
    },
    clearCompany() {
      this.company = {
        ...this.company,
        id: null,
        ogrn: null,
        fullName: null,
        contactPhone: null,
        contactEmail: null,
        contactSite: null,
        director: {},
      };
    },
  },

  watch: {
    company: {
      deep: true,
      handler: function () {
        this.$emit('change', this.company)
      },
    }
  }
}
</script>
