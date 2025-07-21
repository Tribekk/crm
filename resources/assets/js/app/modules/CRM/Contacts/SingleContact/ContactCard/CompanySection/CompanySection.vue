<template>
  <div>
    <main-company-section :contact="contact" />
    <bank-account-company-section :contact="contact" />
    <director-company-section :contact="contact" />
    <founders-company-section :contact="contact" />
  </div>
</template>
<script>

import InnSearch from "@app/components/InnSearch/CompanySearch.vue";
import {isIp} from "@app/util/helper";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import {mapGetters} from "vuex";
import MainCompanySection from "@app/modules/CRM/Contacts/SingleContact/ContactCard/CompanySection/MainCompanySection.vue";
import BankAccountCompanySection from "@app/modules/CRM/Contacts/SingleContact/ContactCard/CompanySection/BankAccountCompanySection.vue";
import DirectorCompanySection from "@app/modules/CRM/Contacts/SingleContact/ContactCard/CompanySection/DirectorCompanySection.vue";
import FoundersCompanySection from "@app/modules/CRM/Contacts/SingleContact/ContactCard/CompanySection/FoundersCompanySection.vue";

export default {
  name: "CompanySection",
  components: {BankAccountCompanySection, MainCompanySection, DirectorCompanySection, FoundersCompanySection, YoDatePicker, InnSearch},
  props: {
    contact: {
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
    contactId() {
      return this.$route.params.id
    },
    isNewContact() {
      return !this.contactId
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
      const entity = {
        ...this.contact.entity,
        inn: company.inn,
        kpp: company.kpp,
        ogrn: company.ogrn,
        address: company.address ?? null,
        short_name: company.shortName,
      }
      this.$emit('change', {...this.contact, entity})
    },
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
