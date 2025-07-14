<template>
  <div>
    <modal ref="createAgent">
      <template v-slot:title>
        Создание нового агента
      </template>
      <template v-slot:body>
        <div class="p-4 mt-2 grid grid-cols-3 gap-2">
          <div class="col-span-1 text-gray-400">Тип</div>
          <div class="col-span-2">
            <yo-select
              v-model="agent.type"
              :list="partnerType"
              option-key="title"
              value-key="id"
            />
          </div>

          <template v-if="isFL">
            <div class="col-span-1 text-gray-400 flex items-center">Категория</div>
            <div class="col-span-2">
              <yo-select
                v-model="agent.category"
                :list="agentCategory"
                option-key="title"
                value-key="id"
              />
            </div>
          </template>

          <div class="col-span-1 text-gray-400">Источник</div>
          <div class="col-span-2">
            <yo-select
              v-model="agent.platform"
              :list="platformType"
              option-key="title"
              value-key="id"
            />
          </div>
          <div class="col-span-1 text-gray-400">Наименование</div>
          <div class="col-span-2">
            <input
              v-model="agent.name"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
          <div class="col-span-3 text-gray-400 my-2 font-bold">Основной контакт</div>
          <div class="col-span-1 text-gray-400">Фамилия *</div>
          <div class="col-span-2">
            <input
              v-model="agent.last_name"
              autocomplete="off"
              class="form-control"
              type="text"
              @input="lastNameChange"
            >
          </div>
          <div class="col-span-1 text-gray-400">Имя *</div>
          <div class="col-span-2">
            <input
              v-model="agent.first_name"
              autocomplete="off"
              class="form-control"
              type="text"
              @input="fioChange"
            >
          </div>
          <div class="col-span-1 text-gray-400">Отчество</div>
          <div class="col-span-2">
            <input
              v-model="agent.middle_name"
              autocomplete="off"
              class="form-control"
              type="text"
              @input="fioChange"
            >
          </div>
          <div class="col-span-1 text-gray-400">Дата рождения</div>
          <div class="col-span-2">
            <yo-date-picker
              v-model="agent.birth_date"
              format="DD.MM.YYYY"
              placeholder="дд.мм.гггг"
              position="right"
            />
          </div>
          <div class="col-span-1 text-gray-400">Должность</div>
          <div class="col-span-2">
            <input
              v-model="agent.position"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
          <div class="col-span-1 text-gray-400">Email</div>
          <div class="col-span-2">
            <input
              v-model="agent.contact_email"
              autocomplete="off"
              class="form-control"
              type="text"
            >
          </div>
          <div class="col-span-1 text-gray-400">Телефон</div>
          <div class="col-span-2">
            <phone-input
              v-model="agent.contact_phone"
            />
          </div>
        </div>
        <template v-if="isCompany">
          <div class="p-4 mt-2 grid grid-cols-3 gap-2">
            <div class="col-span-3 text-gray-400 my-2 font-bold">Организация агента</div>
          </div>
          <company-search
            v-model="entity.inn"
            @input="companyOnChange"
          />
          <div class="p-4 mt-2 grid grid-cols-3 gap-2">
            <div class="col-span-1 text-gray-400">{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</div>
            <div class="col-span-2">
              <input
                v-model="entity.ogrn"
                autocomplete="off"
                class="form-control"
                type="text"
              >
            </div>
            <div v-if="!isIP" class="col-span-1 text-gray-400">КПП</div>
            <div v-if="!isIP" class="col-span-2">
              <input
                v-model="entity.kpp"
                autocomplete="off"
                class="form-control"
                type="text"
              >
            </div>
            <div class="col-span-1 text-gray-400">Наименование (сокращенное)</div>
            <div class="col-span-2">
              <input
                v-model="entity.shortName"
                autocomplete="off"
                class="form-control"
                type="text"
              >
            </div>
            <div class="col-span-1 text-gray-400">Адрес</div>
            <div class="col-span-2">
              <input
                v-model="entity.address"
                autocomplete="off"
                class="form-control"
                type="text"
              >
            </div>
            <div class="col-span-1 text-gray-400">БИК банка</div>
            <div class="col-span-2">
              <input
                v-model="entity.bankBik"
                @change="loadBankByBik"
                autocomplete="off"
                class="form-control"
                type="text"
              >
            </div>
            <div class="col-span-1 text-gray-400">Банк</div>
            <div class="col-span-2">
              <input
                v-model="entity.bankName"
                class="form-control"
                type="text"
                disabled
              >
            </div>
            <div class="col-span-1 text-gray-400">Корреспондентский счет</div>
            <div class="col-span-2">
              <input
                v-model="entity.bankCorrespondentAccount"
                class="form-control"
                type="text"
                disabled
              >
            </div>
            <div class="col-span-1 text-gray-400">Расчетный счет</div>
            <div class="col-span-2">
              <input
                v-model="entity.bankAccountNumber"
                class="form-control"
                type="text"
              >
            </div>
          </div>
        </template>
        <div v-if="isDuplicate" class="alert alert-warning">
          Такой агент уже существует
        </div>
      </template>
      <template v-slot:footer>
        <button class="btn _sm _primary" @click="hide">Отменить</button>
        <button :disabled="isDuplicate" class="btn _sm btn-primary ml-2" @click="save">
          Создать
        </button>
      </template>
    </modal>
  </div>
</template>
<script>

import YoSelect from "@/js/api/components/YoSelect.vue";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import UserMultiSelect from "@/js/api/components/UserMultiSelect.vue";
import InnSearch from "@app/components/InnSearch/CompanySearch.vue";
import CompanySearch from "@app/components/InnSearch/CompanySearch.vue";
import {AgentCategory, PartnerType, PlatformType} from "@/js/api/Enums/EnumList";
import {fioSplit, isIp} from "@app/util/helper";
import ApiAgentService from "@/js/api/AgentService";

export default {
  name: "CreateAgentModal",
  components: {
    CompanySearch,
    InnSearch, UserMultiSelect, YoDatePicker,
    Modal,
    YoSelect
  },
  computed: {
    isIP() {
      return isIp(this.entity.inn)
    },
    isFL() {
      return this.agent.type === PartnerType.FL.id
    },
    isCompany() {
      return this.agent.type === PartnerType.ORG.id
    },
    agentEntitiesInn() {
      if (!this.agent.entities) return [];
      return this.agent.entities.map(entity => entity.inn)
    },
    isDuplicate() {
      if (this.isCompany && this.agentEntitiesInn.length !== 0) {
        return !!this.agents.find(agent => !!agent.entities.find(entity => this.agentEntitiesInn.includes(entity.inn))
          && agent.id !== this.agent.id
        )
      }
      return !!this.agents.find(a =>
        a.last_name === this.agent.last_name
        && (a.first_name === this.agent.first_name || !this.agent.first_name)
        && a.id !== this.agent.id
      )
    },
  },
  async created() {
    this.loadAgents()
  },
  data() {
    let platformType = Object.values(PlatformType).map(item => {
      return {
        id: item.id, title: item.title
      }
    });
    platformType.push({id: null, title: 'Не задано'})
    return {
      companies: [],
      sourceCompanyId: null,
      agents: [],
      agent: {
        type: PartnerType.FL.id,
        contacts: [],
      },
      entity: {
        inn: null,
      },
      partnerType: Object.values(PartnerType),
      agentCategory: Object.values(AgentCategory),
      platformType,
    }
  },
  methods: {
    async loadAgents() {
      this.agents = await ApiAgentService.get()
    },
    lastNameChange() {
      let fio = fioSplit(this.agent.last_name);
      if (!fio) return
      this.agent = {
        ...this.agent,
        last_name: fio.lastName, first_name: fio.firstName, middle_name: fio.middleName
      }
      this.fioChange()
    },
    fioChange() {
      const fio = [
        this.agent.last_name,
        this.agent.first_name,
        this.agent.middle_name,
      ]
      this.agent = {...this.agent, name: fio.join(' ')}
    },
    companyOnChange(value) {
      this.agent = {
        ...this.agent,
        last_name: value.director.person.lastName ?? null,
        first_name: value.director.person.firstName ?? null,
        middle_name: value.director.person.middleName ?? null,
        position: value.director.position ?? null,
        name: value.shortName,
      }
      this.entity = {
        ...this.entity,
        ...value,
        id: this.entity.id
      };
    },
    loadBankByBik() {
      this.$loader.show()
      this.$server.get('/bank/search/' + this.entity.bankBik).then(response => {
        this.entity = {
          ...this.entity,
          bankName: response.data.data.name,
          bankCorrespondentAccount: response.data.data.ks,
        }
      }).finally(() => this.$loader.hide());
    },
    show() {
      this.$refs.createAgent.show();
    },
    hide() {
      this.$refs.createAgent.hide();
    },
    async save() {
      this.$loader.show();
      const response = await ApiAgentService.create({
        ...this.agent,
        entities: [this.entity]
      })
      this.$loader.hide()
      this.$emit('update', response)
      this.hide()
    },
  },
}
</script>
