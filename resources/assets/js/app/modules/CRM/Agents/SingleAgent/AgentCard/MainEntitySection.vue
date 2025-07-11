<template>
  <div class="px-4 mt-2 grid grid-cols-3 gap-2">
    <div class="col-span-1 text-gray-400 flex items-center">ИНН</div>
    <div class="col-span-2">
      <inn-search
        ref="innSearch"
        v-model="value.inn"
        @update="innUpdate"
        :disabled="readonly"
      />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</div>
    <div class="col-span-2">
      <input
        v-model="value.ogrn"
        class="form-control"
        type="text"
        autocomplete="off"
        :disabled="readonly"
      />
    </div>

    <div v-if="!isIP" class="col-span-1 text-gray-400 flex items-center">КПП</div>
    <div v-if="!isIP" class="col-span-2">
      <input
        v-model="value.kpp"
        class="form-control"
        type="text"
        autocomplete="off"
        :disabled="readonly"
      />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Наименование (сокращенное)</div>
    <div class="col-span-2">
      <input
        v-model="value.short_name"
        class="form-control"
        type="text"
        autocomplete="off"
        :disabled="readonly"
      />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Адрес</div>
    <div class="col-span-2">
      <input
        v-model="value.address"
        class="form-control"
        type="text"
        autocomplete="off"
        :disabled="readonly"
      />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">БИК банка</div>
    <div class="col-span-2">
      <input
        v-model="value.bank_bik"
        @change="loadBankByBik"
        class="form-control"
        type="text"
        autocomplete="off"
        :disabled="readonly"
      />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Банк</div>
    <div class="col-span-2">
      <input
        v-model="value.bank_name"
        class="form-control"
        type="text"
        disabled
      />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Корр. счет</div>
    <div class="col-span-2">
      <input
        v-model="value.bank_correspondent_account"
        class="form-control"
        type="text"
        disabled
      />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Расчетный счет</div>
    <div class="col-span-2">
      <input
        v-model="value.bank_account_number"
        class="form-control"
        type="text"
        :disabled="readonly"
      />
    </div>

    <div class="col-span-3 text-gray-400 text-right mt-2">
      <button class="btn btn-sm btn-danger" @click="$emit('remove')">
        Удалить организацию
      </button>
    </div>
  </div>
</template>

<script>

import InnSearch from "@app/components/InnSearch/CompanySearch.vue";
import {isIp} from "@app/util/helper";

export default {
  name: "MainEntitySection",
  components: {InnSearch},
  props: {
    value: {
      type: Object,
      required: true
    },
  },
  data() {
    return {
      companies: [],
      sourceCompanyId: null,
    };
  },
  computed: {
    isIP() {
      return isIp(this.value.inn)
    },
    readonly() {
      return !this.$store.getters['user/hasPermission']('agent.write')
    },
  },
  methods: {
    // TODO: INN UPDATE
    innUpdate(companies) {
      if (companies.length === 0) return;
      this.companies = companies.filter(item => item.source === 'CRM_COMPANY')
      if (this.companies.length === 0) {
        this.companies = companies;
      }
      const company = this.companies.find(item => item.source === 'CRM_COMPANY');
      this.sourceCompanyId = !!company ? company.id : this.companies[0].id;
      this.selectCompany();
    },
    selectCompany() {
      const company = this.companies.find(c => c.id === this.sourceCompanyId);
      this.$emit('change', {
        ...this.value,
        inn: company.inn,
        kpp: company.kpp,
        ogrn: company.ogrn,
        address: company.address ?? null,
        short_name: company.shortName,
      })
    },
    loadBankByBik() {
      this.$loader.show()
      this.$server.get('/bank/search/' + this.value.bank_bik).then(response => {
        this.$emit('change', {
          ...this.value,
          bank_name: response.data?.data?.name ?? null,
          bank_correspondent_account: response.data?.data?.ks ?? null,
        })
      }).catch(() => {
        this.$emit('change', {
          ...this.value,
          bank_name: null,
          bank_correspondent_account: null,
        })
      }).finally(() => this.$loader.hide());
    },
  }
}
</script>
