<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400 flex items-center">ИНН</div>
      <div class="col-span-2">
        <inn-search
          ref="innSearch"
          v-model="contact.entity.inn"
          @update="innUpdate"
          :disabled="!isNewContact || readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</div>
      <div class="col-span-2">
        <yo-input v-model="contact.entity.ogrn" />
      </div>
      <div v-if="!isIP" class="col-span-1 text-gray-400 flex items-center">КПП</div>
      <div v-if="!isIP" class="col-span-2">
        <yo-input v-model="contact.entity.kpp" />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Наименование компании</div>
      <div class="col-span-2">
        <yo-input v-model="contact.entity.short_name" />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">ФИО</div>
      <div class="col-span-2">
        <input
          v-model="contact.fio"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Телефон</div>
      <div class="col-span-2">
        <phone-input
          v-model="contact.phone"
          placeholder="Введите номер телефона"
          class="form-control"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Email</div>
      <div class="col-span-2">
        <input
          v-model="contact.email"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Должность</div>
      <div class="col-span-2">
        <input
          v-model="contact.position"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Адрес</div>
      <div class="col-span-2">
        <input
          v-model="contact.person.address"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Дата рождения</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="contact.person.birth_date"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
          :disabled="readonly"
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

<style scoped>
/* Общие стили для инпутов внутри компонента */
input.form-control,
.phone-input input,
yo-input ::v-deep input,
inn-search ::v-deep input {
  height: 2.25rem;
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.5rem;
  /* margin-left: 0.5rem; */
  box-sizing: border-box;
}

::v-deep(.datepicker__input) {
  height: 2.25rem;
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.5rem;
  /* margin-left: 0.5rem; */
  box-sizing: border-box;
}

.inn-search ::v-deep input {
  height: 2.25rem;
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.5rem;
  /* margin-left: 0.5rem; */
  box-sizing: border-box;
}

/* Стили для всех полей */

input.form-control,
::v-deep(.yo-input input),
::v-deep(.yo-date-picker input),
::v-deep(.inn-search input),
::v-deep(.phone-input input) {
  height: 2.25rem;
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.5rem;
  box-sizing: border-box;
}

</style>
