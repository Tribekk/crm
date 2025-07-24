<template>
  <div>
    <company-search v-model="value.inn" @update="companyOnChange" :disabled="readonly"/>
    <div class="px-4 mt-2 grid grid-cols-3 gap-2">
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
          v-model="value.shortName"
          class="form-control"
          type="text"
          autocomplete="off"
          :disabled="readonly"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Адрес *</div>
      <div class="col-span-2">
        <input
          v-model="value.address"
          class="form-control"
          type="text"
          autocomplete="off"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-3 text-right mb-2">
        <button v-if="!showAddress" class="btn btn-sm btn-link p-0" @click.prevent="showAddress = true">разложить</button>
        <button v-else class="btn btn-sm btn-link p-0" @click.prevent="showAddress = false">свернуть</button>
      </div>

    </div>
    <address-data
      v-if="showAddress"
      v-model="value.addressData"
      @change="addressDataOnChange"
      view="grid"
    />
    <div class="px-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400 flex items-center">БИК банка</div>
      <div class="col-span-2">
        <input
          v-model="value.bankBik"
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
          v-model="value.bankName"
          class="form-control"
          type="text"
          disabled
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Корр. счет</div>
      <div class="col-span-2">
        <input
          v-model="value.bankCorrespondentAccount"
          class="form-control"
          type="text"
          disabled
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Расчетный счет</div>
      <div class="col-span-2">
        <input
          v-model="value.bankAccountNumber"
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
  </div>
</template>

<script>

import CompanySearch from "@app/components/InnSearch/CompanySearch.vue";
import {isIp} from "@app/util/helper";
import AddressData from "@app/components/Address/AddressData.vue";

export default {
  name: "MainEntitySection",
  components: {AddressData, CompanySearch},
  props: {
    value: {
      type: Object,
      required: true
    },
  },
  data() {
    return {
      showAddress: false,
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
    companyOnChange(value) {
      this.$emit('change', { ...value, id: (this.value.id ?? null) });
    },
    addressDataOnChange(value) {
      this.$emit('change', {
        ...this.value,
        addressData: { ...value },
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
