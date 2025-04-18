<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Расчетный счет
      </div>
      <div class="col-span-1 text-gray-400">БИК *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.bank_bik"
          placeholder="БИК банка"
          @change="loadBankByBik"
          readonle
        />
      </div>
      <div class="col-span-1 text-gray-400">Расчетный счет *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.bank_account_number"
          placeholder="Расчетный счет"
          readonle
        />
      </div>
      <div class="col-span-1 text-gray-400">Банк *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.bank_name"
          :disabled="true"
          placeholder="Банк"
        />
      </div>
      <div class="col-span-1 text-gray-400">Корреспондентский счет *</div>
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

import InnSearch from "@app/components/InnSearch.vue";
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
