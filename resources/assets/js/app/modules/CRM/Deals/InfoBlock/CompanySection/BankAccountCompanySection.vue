<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Расчетный счет
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">БИК *</div>
      <div class="col-span-2">
        <yo-input
            v-model="deal.company.entity.bankBik"
            placeholder="БИК банка"
            @change="loadBankByBik"
            :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Расчетный счет *</div>
      <div class="col-span-2">
        <yo-input
            v-model="deal.company.entity.bankAccountNumber"
            placeholder="Расчетный счет"
            :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Банк *</div>
      <div class="col-span-2">
        <yo-input
            v-model="deal.company.entity.bankName"
            :disabled="true"
            placeholder="Банк"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Корреспондентский счет *</div>
      <div class="col-span-2">
        <yo-input
            v-model="deal.company.entity.bankCorrespondentAccount"
            :disabled="true"
            placeholder="Корреспондентский счет"
        />
      </div>
    </div>
  </div>
</template>
<script>
import {mapGetters} from "vuex";

export default {
  name: "BankAccountCompanySection",
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
    },
  },
  methods: {
    loadBankByBik() {
      this.deal.company.entity = {
        ...this.deal.company.entity,
        bankName: null,
        bankCorrespondentAccount: null,
      }
      this.$loader.show()
      this.$server.get('/bank/search/' + this.deal.company.entity.bankBik).then(response => {
        this.deal.company.entity = {
          ...this.deal.company.entity,
          bankName: response.data.data.name,
          bankCorrespondentAccount: response.data.data.ks,
        }
      }).finally(() => this.$loader.hide());
    },
  },
}
</script>

