<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Расчетный счет
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">БИК *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.bank_bik"
          placeholder="БИК банка"
          @change="loadBankByBik"
          :disabled="readonly"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Расчетный счет *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.bank_account_number"
          placeholder="Расчетный счет"
          :disabled="readonly"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Банк *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.bank_name"
          :disabled="true"
          placeholder="Банк"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Корр счет *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.bank_correspondent_account"
          :disabled="true"
          placeholder="Корреспондентский счет"
        />
      </div>
    </div>
  </div>
</template>

<script>

import InnSearch from "@app/components/InnSearch/CompanySearch.vue";
import {isIp} from "@app/util/helper";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import {mapGetters} from "vuex";

export default {
  name: "BankAccountCompanySection",
  components: {YoDatePicker, InnSearch},
  props: {
    contact: {
      type: Object,
      required: true
    },
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    readonly() {
      return !this.$store.getters['user/hasPermission']('agent.write')
        || (!!this.contact.owner_id && this.contact.owner_id !== this.userId)
    },
  },
  methods: {
    loadBankByBik() {
      this.contact.entity = {
        ...this.contact.entity,
        bank_name: null,
        bank_correspondent_account: null,
      }
      this.$loader.show()
      this.$server.get('/bank/search/' + this.contact.entity.bank_bik).then(response => {
        this.contact.entity = {
          ...this.contact.entity,
          bank_name: response.data.data.name,
          bank_correspondent_account: response.data.data.ks,
        }
      }).finally(() => this.$loader.hide());
    },
  },
  watch: {},
}
</script>

<style scoped>
::v-deep(.yo-input input) {
  height: 2.25rem;
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.5rem;
  box-sizing: border-box;
}
</style>
