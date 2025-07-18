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
}
</script>
