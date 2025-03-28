<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-3">
        <yo-select
          v-model="agent.type"
          :list="partnerType"
          option-key="title"
          value-key="id"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-3 text-gray-400 my-2 font-bold">Основной контакт</div>
      <div class="col-span-1 text-gray-400">Фамилия *</div>
      <div class="col-span-2">
        <input
          v-model="agent.last_name"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400">Имя *</div>
      <div class="col-span-2">
        <input
          v-model="agent.first_name"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400">Отчество</div>
      <div class="col-span-2">
        <input
          v-model="agent.middle_name"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400">Дата рождения</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="agent.birth_date"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400">Должность</div>
      <div class="col-span-2">
        <input
          v-model="agent.position"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400">Email</div>
      <div class="col-span-2">
        <input
          v-model="agent.contact_email"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400">Телефон</div>
      <div class="col-span-2">
        <phone-input
          v-model="agent.contact_phone"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400">Сайт</div>
      <div class="col-span-2">
        <input
          v-model="agent.contact_site"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <template v-if="isOrg">
        <div class="col-span-3 text-gray-400 my-2 font-bold">Организация агента</div>
        <div class="col-span-1 text-gray-400">ИНН</div>
        <div class="col-span-2">
          <inn-search
            ref="innSearch"
            v-model="agent.entity.inn"
            @update="innUpdate"
            :disabled="readonly"
          />
        </div>
        <div class="col-span-1 text-gray-400">{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.ogrn"
            autocomplete="off"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
        </div>
        <div v-if="!isIP" class="col-span-1 text-gray-400">КПП</div>
        <div v-if="!isIP" class="col-span-2">
          <input
            v-model="agent.entity.kpp"
            autocomplete="off"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
        </div>
        <div class="col-span-1 text-gray-400">Наименование (сокращенное)</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.short_name"
            autocomplete="off"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
        </div>
        <div class="col-span-1 text-gray-400">Адрес</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.address"
            autocomplete="off"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
        </div>
        <div class="col-span-1 text-gray-400">БИК банка</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_bik"
            @change="loadBankByBik"
            autocomplete="off"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
        </div>
        <div class="col-span-1 text-gray-400">Банк</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_name"
            class="form-control"
            type="text"
            disabled
          >
        </div>
        <div class="col-span-1 text-gray-400">Корреспондентский счет</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_correspondent_account"
            class="form-control"
            type="text"
            disabled
          >
        </div>
        <div class="col-span-1 text-gray-400">Расчетный счет</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_account_number"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
        </div>
      </template>
    </div>
  </div>
</template>
<script>

import InnSearch from "@app/components/InnSearch.vue";
import {isIp} from "@app/util/helper";
import {PartnerType} from "@/js/api/Enums/EnumList";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";

export default {
  name: "MainSection",
  components: {YoDatePicker, YoSelect, InnSearch},
  props: {
    agent: {
      type: Object,
      required: true
    },
  },
  data() {
    return {
      companies: [],
      sourceCompanyId: null,
      partnerType: Object.values(PartnerType)
    };
  },
  async mounted() {
  },
  computed: {
    agentId() {
      return this.$route.params.id
    },
    isNewAgent() {
      return !this.agentId
    },
    isIP() {
      return isIp(this.agent.entity.inn)
    },
    isOrg() {
      return this.agent.type === PartnerType.ORG.id
    },
    readonly() {
      return !this.$store.getters['user/hasPermission']('agent.write')
    },
  },
  methods: {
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
        ...this.agent.entity,
        inn: company.inn,
        kpp: company.kpp,
        ogrn: company.ogrn,
        address: company.address,
        short_name: company.shortName,
      }
      this.$emit('change', {
        ...this.agent,
        last_name: company.director.lastName ?? null,
        first_name: company.director.firstName ?? null,
        middle_name: company.director.middleName ?? null,
        position: company.director.position ?? null,
        entity
      })
    },
    loadBankByBik() {
      this.$emit('change', {
        ...this.agent,
        entity: {
          ...this.agent.entity,
          bank_name: null,
          bank_correspondent_account: null,
        }
      })
      this.$loader.show()
      this.$server.get('/bank/search/' + this.agent.entity.bank_bik).then(response => {
        this.$emit('change', {
          ...this.agent,
          entity: {
            ...this.agent.entity,
            bank_name: response.data.data.name,
            bank_correspondent_account: response.data.data.ks,
          }
        })
      }).finally(() => this.$loader.hide());
    },
  },
  watch: {},
}
</script>
