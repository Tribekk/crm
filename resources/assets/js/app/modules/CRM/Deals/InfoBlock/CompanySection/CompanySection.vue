<template>
  <div>
    <main-company-section />
    <bank-account-company-section />
    <director-company-section />
    <founders-company-section />
    <contacts-company-section v-if="$store.getters['user/hasPermission']('company.read.contact')" />
  </div>
</template>
<script>
import {mapGetters, mapMutations} from "vuex";
import MainCompanySection from "@app/modules/CRM/Deals/InfoBlock/CompanySection/MainCompanySection.vue";
import BankAccountCompanySection from "@app/modules/CRM/Deals/InfoBlock/CompanySection/BankAccountCompanySection.vue";
import DirectorCompanySection from "@app/modules/CRM/Deals/InfoBlock/CompanySection/DirectorCompanySection.vue";
import ContactsCompanySection from "@app/modules/CRM/Deals/InfoBlock/CompanySection/ContactsCompanySection.vue";
import FoundersCompanySection from "@app/modules/CRM/Deals/InfoBlock/CompanySection/FoundersCompanySection.vue";

export default {
  name: "CompanySection",
  components: {
    FoundersCompanySection,
    ContactsCompanySection,
    DirectorCompanySection,
    BankAccountCompanySection,
    MainCompanySection,
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
    }),
    isNewDeal() {
      return this.$route.name === 'crm-new-deal'
    },
  },
  async created() {
    if (this.isNewDeal && this.$route.params.company) {
      this.deal.company = {...this.$route.params.company};
    }
  },
}
</script>
