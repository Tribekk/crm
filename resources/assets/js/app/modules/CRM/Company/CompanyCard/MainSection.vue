<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">ИНН</div>
      <div class="col-span-2">
        <inn-input
          v-model="company.entity.inn"
          placeholder="Введите ИНН"
          @input="searchCompany(company.entity.inn)"
        />
      </div>
      <template v-if="!isNewCompany">
        <div class="col-span-1 text-gray-400">Наименование</div>
        <div class="col-span-2 relative">
          <yo-input
            v-model="company.entity.shortName"
            :disabled="true"
            placeholder="Введите наименование"
          />
          <div class="text-right">
            <router-link
              v-if="company.entity.brokerId && $store.getters['user/hasPermission']('broker.read')"
              :to="{name: 'broker-company', params: { id: company.entity.brokerId }}"
              target='_blank'
            >
              В базе
            </router-link>
          </div>
        </div>
      </template>
      <template v-else>
        <div class="col-span-1 text-gray-400">Наименование</div>
        <div class="col-span-2 relative">
          <yo-select
            v-if="companies.length > 1"
            v-model="newCompanyData.title"
            :disabled="companies.length === 0"
            :list="companies"
            class="col-span-2"
            option-key="title"
            value-key="id"
          />
          <template v-else>
            <yo-input
              v-model="newCompanyData.title"
              :disabled="true"
            />
            <div class="text-right">
              <router-link
                v-if="company.entity.brokerId && $store.getters['user/hasPermission']('broker.read')"
                :to="{name: 'broker-company', params: { id: company.entity.brokerId }}"
                target='_blank'
              >
                В базе
              </router-link>
            </div>
          </template>
        </div>
      </template>
      <div class="col-span-1 text-gray-400">ОГРН</div>
      <div class="col-span-2">
        <ogrn-input
          v-model="company.entity.ogrn"
          disabled
        />
      </div>
      <div class="col-span-1 text-gray-400">Раб. тел</div>
      <div class="col-span-2">
        <phone-input
          v-model="company.entity.contactPhone"
          :disabled="!hasCompany"
          placeholder="Введите номер телефона"
        />
      </div>
      <div class="col-span-1 text-gray-400">Email</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.contactEmail"
          :disabled="!hasCompany"
          placeholder="Введите email"
          type="email"
        />
      </div>
      <div class="col-span-1 text-gray-400">Веб сайт</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.contactSite"
          :disabled="!hasCompany"
          placeholder="Введите сайт"
        />
      </div>
      <div class="col-span-1 text-gray-400">Ответственный</div>
      <div class="col-span-2">
        <user-select
          v-model="company.responsibleUserId"
          :options="assignableUserOptions"
          :disabled="!hasCompany"
        />
      </div>
      <div class="col-span-1 text-gray-400">Отдел</div>
      <div class="col-span-2">
        <yo-input
          :value="responsibleUserDepartment"
          :disabled="true"
        />
      </div>

      <div class="col-span-1 text-gray-400">
        Источник
      </div>
      <div class="col-span-2">
        <yo-select
          v-model="company.sourceType"
          :list="DealSourceType.forSelect()"
          class="col-span-2"
          placeholder="Выберите источник"
          @change="sourceTypeChange"
        />
      </div>
      <template v-if="company.sourceType === DealSourceType.ENTRY.id">
        <div class="col-span-1 text-gray-400">
          Канал источника
        </div>
        <div class="col-span-2">
          <yo-select
            v-model="company.sourceChannel"
            :disabled="true"
            :list="DealSourceChannel.forSelect()"
            class="col-span-2"
            placeholder="Канал источника"
          />
        </div>
      </template>
      <template v-if="company.sourceType === DealSourceType.AGENTS.id">
        <div class="col-span-1 text-gray-400">
          Агент
        </div>
        <div class="col-span-2">
          <yo-select
            v-model="company.sourceAgentId"
            :list="agentOptions"
            class="col-span-2"
            option-key="name"
            placeholder="Выберите агента"
            value-key="id"
            @change="agentChange"
          />
        </div>
        <div v-if="company.sourceAgentId" class="col-span-3">
          <div class="alert alert-secondary text-sm">
            <div v-if="selectedAgent.type === 'ORG' && !!selectedAgent.entity" class="mb-2">
              <router-link
                :to="{name: 'agent', params: {id: selectedAgent.id}}"
                class="font-bold text-decoration-underline cursor-pointer"
                target='_blank'
              >
                {{ selectedAgent.entity.short_name ?? selectedAgent.entity.full_name }}
              </router-link><br/>
              <span v-if="selectedAgent.entity.inn">ИНН <b>{{ selectedAgent.entity.inn }}</b></span>
              <span v-if="selectedAgent.entity.kpp" class="ml-1">КПП <b>{{ selectedAgent.entity.kpp ?? '-' }}</b></span>
              <span v-if="selectedAgent.entity.ogrn" class="ml-1">
                {{ isSelectedAgentIP ? 'ОГРНИП' : 'ОГРН' }}
                <b>{{ selectedAgent.entity.ogrn ?? '-' }}</b>
              </span>
            </div>
            <div class="mb-2" v-else>
              <div class="font-bold">
                <router-link
                  :to="{name: 'agent', params: {id: selectedAgent.id}}"
                  class="font-bold text-decoration-underline cursor-pointer"
                  target='_blank'
                >
                  {{ selectedAgent.last_name }}
                  {{ selectedAgent.first_name }}
                  {{ selectedAgent.middle_name }}
                </router-link>
              </div>
            </div>
            <div>
              Телефон: <b>{{ selectedAgent.contact_phone ?? 'не указан' }}</b>
              <a
                v-if="whatsapp(selectedAgent.contact_phone)"
                :href="whatsapp(selectedAgent.contact_phone)"
                target="_blank"
                v-tooltip="'Открыть диалог в WhatsApp'"
              >
                <i class="pi pi-whatsapp" />
              </a>
            </div>
            <div>
              Email:
              <a v-if="mailto(selectedAgent.contact_email)" :href="mailto(selectedAgent.contact_email)" target="_blank" class="font-bold">
                {{ selectedAgent.contact_email }}
              </a>
              <b v-else>
                не указан
              </b>
            </div>
          </div>
        </div>
        <template v-if="agentContactOptions.length > 0">
          <div class="col-span-1 text-gray-400">
            Менеджер агента
          </div>
          <div class="col-span-2">
            <yo-select
              v-model="company.sourceAgentContactId"
              :list="agentContactOptions"
              class="col-span-2"
              option-key="fio"
              placeholder="Выберите менеджера"
              value-key="id"
            />
          </div>
          <div v-if="!!selectedAgentContact" class="col-span-3">
            <div class="alert alert-secondary text-sm">
              <div class="flex items-center gap-2">
                Телефон: <b>{{ selectedAgentContact.phone ?? 'не указан' }}</b>
                <a
                  v-if="whatsapp(selectedAgentContact.phone)"
                  :href="whatsapp(selectedAgentContact.phone)"
                  target="_blank"
                  v-tooltip="'Открыть диалог в WhatsApp'"
                >
                  <i class="pi pi-whatsapp" />
                </a>
              </div>
              <div>
                Email:
                <a v-if="mailto(selectedAgentContact.email)" :href="mailto(selectedAgentContact.email)" target="_blank" class="font-bold">
                  {{ selectedAgentContact.email }}
                </a>
                <b v-else>
                  не указан
                </b>
              </div>
            </div>
          </div>
        </template>
      </template>
    </div>

    <!-- Контактные данные -->
    <template v-if="!isNewCompany">
      <div class="p-4 mt-2 grid grid-cols-3 gap-2">
        <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
          Контакты
          <span v-tooltip="{content:'Создать новый контакт'}" class="pointer" @click="addContact">
            <i class="pi pi-plus-circle text-lg mr-2"/>
          </span>
        </div>
        <template
          v-for="(contact, index) in company.entity.contacts"
        >
          <div class="col-span-3 text-right">
            <v-dropdown :placement="'bottom-end'" class="inline-block">
              <a class="dropdown-toggle w-5 h-5 block">
                <i class="pi pi-ellipsis-h" />
              </a>
              <template #popper>
                <div class="dropdown-menu">
                  <div class="dropdown-content">
                    <div
                      class="dropdown-item cursor-pointer"
                      @click="deleteContact(index)"
                    >
                      Удалить контакт
                    </div>
                  </div>
                </div>

              </template>
            </v-dropdown>
          </div>
          <div class="col-span-1 text-gray-400">
            ФИО
          </div>
          <div class="col-span-2">
            <yo-input v-model="contact.fio"/>
          </div>
          <div class="col-span-1 text-gray-400">
            Телефон
          </div>
          <div class="col-span-2">
            <phone-input v-model="contact.phone"/>
          </div>
          <div class="col-span-1 text-gray-400">
            Email
          </div>
          <div class="col-span-2">
            <yo-input v-model="contact.email" type="email"/>
          </div>
          <hr class="col-span-3 my-3">
        </template>
      </div>
    </template>
  </div>
</template>
<script>

import {mapGetters, mapMutations} from "vuex";
import CrmCompanyService from "@/js/api/CRM/CrmCompanyService";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import {isIp} from "@app/util/helper";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import UserSelect from "@/js/api/components/UserSelect.vue";
import ApiUserService from "@/js/api/UserService";
import {DealSourceChannel, DealSourceType} from "@app/modules/CRM/Enum/EnumList";
import ApiAgentService from "@/js/api/AgentService";
import {whatsapp, mailto} from "@/js/api/filters/filters";

export default {
  name: "MainSection",
  components: {UserSelect, YoGroupedSelect, YoSelect, ContactValues},
  data() {
    return {
      companies: [],
      newCompanyData: {
        id: null,
        title: null,
      },
      assignableUserOptions: [],
      agentOptions: [],
      selectedAgent: {},
      DealSourceType,
      DealSourceChannel,
    };
  },
  async created() {
    await this.loadAssignableUsers()
    await this.loadAgents()
    await this.loadAgent()
    if (this.isNewCompany) {
      this.company.responsibleUserId = this.userId
    }
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
      company: 'company/company',
      duplicate: 'company/duplicate',
      isCompanyModified: 'company/isCompanyModified',
    }),
    isNewCompany() {
      return this.$route.name === 'crm-new-company'
    },
    hasCompany() {
      return !this.duplicate
        && this.company.entity.inn
        && this.company.entity.ogrn;
    },
    agentContactOptions() {
      return this.selectedAgent?.contacts ?? []
    },
    isSelectedAgentIP() {
      return this.selectedAgent?.type === 'ORG' && isIp(this.selectedAgent?.entity?.inn ?? '')
    },
    selectedAgentContact() {
      if (!this.company.sourceAgentContactId) {
        return null;
      }
      return (this.selectedAgent?.contacts ?? []).find(contact => contact.id === this.company.sourceAgentContactId)
    },
    responsibleUserDepartment() {
      if (!this.company.responsibleUserId) {
        return '-'
      }
      const department = this.assignableUserOptions.find(value => {
        return !!value.users.find(user => user.id === this.company.responsibleUserId)
      })
      return department ? department.department : '-';
    },
  },
  methods: {
    ...mapMutations({
      setDuplicate: 'company/setDuplicate',
      addContactFromBlueprint: 'company/addContactFromBlueprint',
      deleteEntityContactByIndex: 'company/deleteEntityContactByIndex',
    }),
    async loadAssignableUsers() {
      this.assignableUserOptions = await ApiUserService.getGroupByDepartment()
    },
    async loadAgents() {
      this.agentOptions = await ApiAgentService.get()
    },
    async loadAgent() {
      if (!this.company.sourceAgentId) {
        return
      }
      const response = await ApiAgentService.find(this.company.sourceAgentId)
      this.selectedAgent = {...response}
    },
    async searchCompany(query) {
      if (!query) {
        return
      }
      this.$loader.show()
      const result = await CrmCompanyService.searchCompanies(query);
      this.setDuplicate((result && result.length > 0)
        ? result.find(item => item.id !== this.company.id)
        : null
      )
      this.$loader.hide()
      if (!this.duplicate) {
        await this.brokerSearch(query);
      }
    },
    async brokerSearch(inn) {
      this.$loader.hide()
      this.companies = [];
      this.newCompanyData = {id: null, title: null};
      const result = await BrokerCompanyService.find(inn);
      if (Object.values(result).length === 0) {
        return;
      }
      this.companies = Object.values(result).map(company => {
        const ogrnLabel = isIp(inn) ? 'ОГРНИП' : 'ОГРН';
        return {
          id: company.id,
          title: company.short_name
            + (company.ogrn ? ` (${ogrnLabel} ${company.ogrn})` : ''),
          full_name: company.full_name,
          ogrn: company.ogrn,
        }
      });
      this.newCompanyData = {...this.companies[0]}
      this.selectCompany(this.newCompanyData.id)
      this.$loader.hide()
    },
    selectCompany(id) {
      const brokerCompany = this.companies.find(c => c.id === id);
      this.company.entity = {
        ...this.company.entity,
        fullName: brokerCompany.full_name,
        ogrn: brokerCompany.ogrn,
      }
    },
    sourceTypeChange() {
      if (!this.company.sourceChannel && this.company.sourceType === DealSourceType.ENTRY.id) {
        this.company.sourceChannel = DealSourceChannel.MANAGER.id
      }
      if (!this.company.sourceAgentId && this.company.sourceType === DealSourceType.AGENTS.id) {
        this.company.sourceAgentId = this.agentOptions[0]?.id ?? null
      }
    },
    agentChange() {
      this.loadAgent()
      this.company.sourceAgentContactId = this.selectedAgent?.contacts[0]?.id ?? null
    },
    whatsapp(phone) {
      return whatsapp(phone)
    },
    mailto(phone) {
      return mailto(phone)
    },
    addContact() {
      this.addContactFromBlueprint()
    },
    deleteContact(index) {
      this.deleteEntityContactByIndex(index)
    },
  },
}
</script>
