<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Расчетный счет
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">БИК *</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.bankBik"
          placeholder="БИК банка"
          @change="loadBankByBik"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Расчетный счет *</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.bankAccountNumber"
          placeholder="Расчетный счет"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Банк *</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.bankName"
          :disabled="true"
          placeholder="Банк"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Корреспондентский счет *</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.bankCorrespondentAccount"
          :disabled="true"
          placeholder="Корреспондентский счет"
        />
      </div>
    </div>
  </div>
</template>
<script>

import {mapGetters, mapMutations} from "vuex";
import {isIp} from "@app/util/helper";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";

export default {
  name: "BankAccountSection",
  data() {
    return {

    };
  },
  computed: {
    ...mapGetters({
      company: 'company/company',
    }),
  },
  methods: {
    loadBankByBik() {
      this.company.entity = {
        ...this.company.entity,
        bankName: null,
        bankCorrespondentAccount: null,
      }
      this.$loader.show()
      this.$server.get('/bank/search/' + this.company.entity.bankBik).then(response => {
        this.company.entity = {
          ...this.company.entity,
          bankName: response.data.data.name,
          bankCorrespondentAccount: response.data.data.ks,
        }
      }).finally(() => this.$loader.hide());
    },
  },
}
</script>
