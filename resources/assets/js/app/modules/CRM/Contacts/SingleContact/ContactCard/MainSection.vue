<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">Наименование компании</div>
      <div class="col-span-2">
        <yo-input :value="contact.entity.short_name" :disabled="true"/>
      </div>
      <div class="col-span-1 text-gray-400">ИНН</div>
      <div class="col-span-2">
        <yo-input :value="contact.entity.inn" :disabled="true"/>
      </div>
      <div class="col-span-1 text-gray-400">ОГРН</div>
      <div class="col-span-2">
        <yo-input :value="contact.entity.ogrn" :disabled="true"/>
      </div>
      <div class="col-span-1 text-gray-400">ФИО</div>
      <div class="col-span-2">
        <input
          v-model="contact.fio"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400">Телефон</div>
      <div class="col-span-2">
        <input
          v-model="contact.phone"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400">Email</div>
      <div class="col-span-2">
        <input
          v-model="contact.email"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
    </div>
  </div>
</template>
<script>

import InnSearch from "@app/components/InnSearch.vue";
import {fioSplit, isIp} from "@app/util/helper";
import {PartnerType, PlatformType} from "@/js/api/Enums/EnumList";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import ApiUserService from "@/js/api/UserService";
import {mapGetters} from "vuex";

export default {
  name: "MainSection",
  components: {YoDatePicker, InnSearch},
  props: {
    contact: {
      type: Object,
      required: true
    },
  },
  data() {
    return {
      // companies: [],
      // sourceCompanyId: null,
    };
  },
  async mounted() {
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    isIP() {
      return isIp(this.contact.entity.inn)
    },
    readonly() {
      return !this.$store.getters['user/hasPermission']('agent.write')
        || (!!this.contact.owner_id && this.contact.owner_id !== this.userId)
    },
  },
  methods: {
    // innUpdate(companies) {
    //   if (companies.length === 0) return;
    //   this.companies = companies.filter(item => item.source === 'CRM_COMPANY')
    //   if (this.companies.length === 0) {
    //     this.companies = companies;
    //   }
    //   const company = this.companies.find(item => item.source === 'CRM_COMPANY');
    //   this.sourceCompanyId = !!company ? company.id : this.companies[0].id;
    //   this.selectCompany();
    // },
    // selectCompany() {
    //   const company = this.companies.find(c => c.id === this.sourceCompanyId);
    //   const entity = {
    //     ...this.agent.entity,
    //     inn: company.inn,
    //     kpp: company.kpp,
    //     ogrn: company.ogrn,
    //     address: company.address,
    //     short_name: company.shortName,
    //   }
    //   this.$emit('change', {
    //     ...this.agent,
    //     last_name: company.director.lastName ?? null,
    //     first_name: company.director.firstName ?? null,
    //     middle_name: company.director.middleName ?? null,
    //     position: company.director.position ?? null,
    //     entity
    //   })
    // },
    // loadBankByBik() {
    //   this.$emit('change', {
    //     ...this.agent,
    //     entity: {
    //       ...this.agent.entity,
    //       bank_name: null,
    //       bank_correspondent_account: null,
    //     }
    //   })
    //   this.$loader.show()
    //   this.$server.get('/bank/search/' + this.agent.entity.bank_bik).then(response => {
    //     this.$emit('change', {
    //       ...this.agent,
    //       entity: {
    //         ...this.agent.entity,
    //         bank_name: response.data.data.name,
    //         bank_correspondent_account: response.data.data.ks,
    //       }
    //     })
    //   }).finally(() => this.$loader.hide());
    // },
  },
  watch: {},
}
</script>
