<template>
  <div class="content">

    <return-route route="agents" title="Список агентов"/>

    <!-- Шапка -->
    <div class="box px-5 mt-4">
      <div class="border-b py-5">
        <div class="text-lg">{{ isNewAgent ? 'Создание нового агента' : agent.name }}</div>
      </div>
      <div class="py-5 flex items-center gap-1">
        <span class="text-sm text-gray-400">ИНН</span> {{ agent.entity.inn ?? '-' }}
        <i
          v-if="agent.entity.inn"
          v-clipboard="() => agent.entity.inn"
          v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
          v-tooltip="{content:'Скопировать ИНН'}"
          class="pi pi-copy text-gray-400 cursor-pointer"
          @click.prevent
        />
        <span class="text-sm text-gray-400 ml-5">{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</span> {{ agent.entity.ogrn ?? '-' }}
        <i
          v-if="agent.entity.ogrn"
          v-clipboard="() => agent.entity.ogrn"
          v-clipboard:success="()=>{$toast.success(isIP?'ОГРНИП скопирован':'ОГРН скопирован')}"
          v-tooltip="{content:isIP?'Скопировать ОГРНИП':'Скопировать ОГРН'}"
          class="pi pi-copy text-gray-400 cursor-pointer"
          @click.prevent
        />
        <span v-if="!!agent.entity.kpp" class="text-sm text-gray-400 ml-5">КПП</span> {{ agent.entity.kpp }}
        <i
          v-if="agent.entity.kpp"
          v-clipboard="() => agent.entity.kpp"
          v-clipboard:success="()=>{$toast.success('КПП скопирован')}"
          v-tooltip="{content:'Скопировать КПП'}"
          class="pi pi-copy text-gray-400 cursor-pointer"
          @click.prevent
        />
      </div>
    </div>

    <!-- Агент -->
    <div class="box p-5 mt-5">
      <div class="border-b mb-4">
        <div class="text-gray-400">Агент</div>
      </div>
      <div class="row">
        <div class="col-12 col-md-3">
          <div class="form-group">
            <label>Фамилия</label>
            <input
              v-model="agent.last_name"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-12 col-md-3">
          <div class="form-group">
            <label>Имя</label>
            <input
              v-model="agent.first_name"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-12 col-md-3">
          <div class="form-group">
            <label>Отчество</label>
            <input
              v-model="agent.middle_name"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-12 col-md-3">
          <div class="form-group">
            <label>Дата рождения</label>
            <yo-date-picker
              v-model="agent.birth_date"
              format="DD.MM.YYYY"
              placeholder="дд.мм.гггг"
              position="right"
            />
          </div>
        </div>
        <div class="col-12 col-md-3 mt-2">
          <div class="form-group">
            <label>Должность</label>
            <input
              v-model="agent.position"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-12 col-md-3 mt-2">
          <div class="form-group">
            <label>Email</label>
            <input
              v-model="agent.entity.contact_email"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-12 col-md-3 mt-2">
          <div class="form-group">
            <label>Телефон</label>
            <phone-input
              v-model="agent.entity.contact_phone"
            />
          </div>
        </div>
        <div class="col-12 col-md-3 mt-2">
          <div class="form-group">
            <label>Сайт</label>
            <input
              v-model="agent.entity.contact_site"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
      </div>
    </div>

    <!-- Организация агента -->
    <div class="box p-5 mt-5">
      <div class="border-b mb-4">
        <div class="text-gray-400">Организация агента</div>
      </div>
      <div class="row">
        <div class="col-12 col-md-4">
          <div class="form-group">
            <label>ИНН</label>
            <inn-search
              ref="innSearch"
              v-model="agent.entity.inn"
              @update="innUpdate"
            />
          </div>
        </div>
        <div :class="{'col-12 col-md-4':!isIP,'col-12 col-md-8':isIP}">
          <div class="form-group">
            <label>{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</label>
            <input
              v-model="agent.entity.ogrn"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div v-if="!isIP" class="col-12 col-md-4">
          <div class="form-group">
            <label>КПП</label>
            <input
              v-model="agent.entity.kpp"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-12 mt-2">
          <div class="form-group">
            <label>Наименование организации</label>
            <input
              v-model="agent.entity.short_name"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-12 mt-2">
          <div class="form-group">
            <label>Адрес</label>
            <input
              v-model="agent.entity.address"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-12 col-md-3 mt-2">
          <div class="form-group">
            <label>БИК банка</label>
            <input
              v-model="agent.entity.bank_bik"
              @change="loadBankByBik"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
        </div>
        <div class="col-12 col-md-3 mt-2">
          <div class="form-group">
            <label>Банка</label>
            <input
              v-model="agent.entity.bank_name"
              class="form-control"
              type="text"
              disabled
            >
          </div>
        </div>
        <div class="col-12 col-md-3 mt-2">
          <div class="form-group">
            <label>Корреспондентский счет</label>
            <input
              v-model="agent.entity.bank_correspondent_account"
              class="form-control"
              type="text"
              disabled
            >
          </div>
        </div>
        <div class="col-12 col-md-3 mt-2">
          <div class="form-group">
            <label>Расчетный счет</label>
            <input
              v-model="agent.entity.bank_account_number"
              class="form-control"
              type="text"
            >
          </div>
        </div>
      </div>
    </div>

    <!-- Менеджеры -->
    <div class="box p-5 mt-5">
      <div class="border-b mb-4">
        <div class="text-gray-400">Менеджеры</div>
      </div>
      <div v-if="agent.contacts.length === 0" class="alert alert-secondary">
        Для агента не создано ни одного менеджера.
        Вы можете <button class="text-underline cursor-pointer" @click="addContact">создать менеджера</button> прям сейчас
      </div>
      <div v-for="(contact, i) in agent.contacts" class="row">
        <div class="col-12 col-md-6 mt-2" :class="{'opacity-25':!!contact.removable}">
          <div class="form-group">
            <label>ФИО</label>
            <input v-model="contact.fio" class="form-control" type="text" :disabled="!!contact.removable">
          </div>
        </div>
        <div class="col-12 col-md-3 mt-2" :class="{'opacity-25':!!contact.removable}">
          <div class="form-group">
            <label>Телефон</label>
            <phone-input v-model="contact.phone"  :disabled="!!contact.removable"/>
          </div>
        </div>
        <div class="col-12 col-md-3 mt-2" :class="{'opacity-25':!!contact.removable}">
          <div class="form-group">
            <label>Email</label>
            <input v-model="contact.email" class="form-control" type="email" :disabled="!!contact.removable">
          </div>
        </div>
        <div class="col-12 text-right text-sm">
          <button
            v-if="!!contact.removable"
            @click="restoreContact(i)"
            class="text-warning cursor-pointer"
            v-tooltip="'Восстановить менеджера'"
          >
            Восстановить
          </button>
          <button
            v-else
            @click="removeContact(i)"
            class="text-danger cursor-pointer"
            v-tooltip="'Удалить менеджера'"
          >
            Удалить
          </button>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-12 text-right">
          <button class="btn btn-sm" @click="addContact">
            Добавить менеджера
          </button>
        </div>
      </div>
    </div>

    <div class="mt-5 flex items-center gap-1 justify-end">
      <button @click="update" class="btn btn-primary">
        Сохранить
      </button>
      <button @click="loadAgent" class="btn">
        Отменить
      </button>
    </div>
  </div>
</template>
<script>
import ApiAgentService from "@/js/api/AgentService";
import {isIp} from "@app/util/helper";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import InnSearch from "@app/components/InnSearch.vue";
import ReturnRoute from "@app/components/ReturnRoute.vue";

export default {
  name: "SingleAgent",
  components: {ReturnRoute, InnSearch, YoDatePicker},
  data() {
    return {
      agent: {
        entity: {
          inn: null
        },
        contacts: [],
      },
      companies: [],
      sourceCompanyId: null,
    };
  },
  async mounted() {
    await this.loadAgent()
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
  },
  methods: {
    async loadAgent() {
      if (this.isNewAgent) {
        return
      }
      this.$loader.show();
      const response = await ApiAgentService.find(this.agentId)
      this.agent = {...response}
      this.$loader.hide();
    },
    async update() {
      if (this.isNewAgent) {
        this.create()
        return
      }
      this.$loader.show();
      const response = await ApiAgentService.update(this.agentId, this.agent)
      this.agent = {...response}
      this.$loader.hide();
    },
    async create() {
      this.$loader.show();
      const response = await ApiAgentService.create(this.agent)
      this.$loader.hide()
      this.$router.push({name: 'agent', params: {id: response.id} })
    },
    addContact() {
      this.agent.contacts.push({})
    },
    removeContact(i) {
      const contact =  { ...this.agent.contacts[i], removable: true };
      this.agent.contacts.splice(i, 1, contact)
    },
    restoreContact(i) {
      const contact =  { ...this.agent.contacts[i], removable: false };
      this.agent.contacts.splice(i, 1, contact)
    },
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
      this.agent = {
        ...this.agent,
        last_name: company.director.lastName ?? null,
        first_name: company.director.firstName ?? null,
        middle_name: company.director.middleName ?? null,
        position: company.director.position ?? null,
        entity
      }
    },
    loadBankByBik() {
      this.agent.entity = {
        ...this.agent.entity,
        bank_name: null,
        bank_correspondent_account: null,
      }
      this.$loader.show()
      this.$server.get('/bank/search/' + this.agent.entity.bank_bik).then(response => {
        this.agent.entity = {
          ...this.agent.entity,
          bank_name: response.data.data.name,
          bank_correspondent_account: response.data.data.ks,
        }
      }).finally(() => this.$loader.hide());
    },
  },
}
</script>
