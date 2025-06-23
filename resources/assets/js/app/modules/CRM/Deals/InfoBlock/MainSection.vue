<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">ИНН *</div>
      <div class="col-span-2 text-right">
        <inn-search
          ref="innSearch"
          v-model="deal.company.entity.inn"
          @update="innUpdate"
          :disabled="!isEditable"
        />
        <button v-if="!!deal.company.entity.id" @click="refresh" class="btn btn-sm btn-link">
          обновить из базы
        </button>
      </div>
      <div class="col-span-1 text-gray-400">Наименование компании *</div>
      <div class="col-span-2">
        <yo-select
          v-if="companies.length > 1"
          v-model="sourceCompanyId"
          :list="companies"
          class="col-span-2"
          option-key="shortName"
          value-key="id"
          @change="selectCompany"
        />
        <template v-else>
          <yo-input v-model="deal.company.entity.shortName" :disabled="true"/>
          <div class="text-right">
            <router-link
              v-if="deal.company.id && $store.getters['user/hasPermission']('company.read')"
              class="mr-2 btn btn-sm btn-link"
              :to="{name:'crm-company', params: {id: deal.company.id}}"
            >
              карточка
            </router-link>
            <router-link
              v-if="deal.company.entity.brokerId"
              class="btn btn-sm btn-link"
              :to="{name: 'broker-company', params: { id: deal.company.entity.brokerId }}"
              target='_blank'
            >
              подсказка
            </router-link>
          </div>
        </template>
      </div>
      <div class="col-span-1 text-gray-400">
        Сумма БГ
        <span v-if="!deal.creditSum"> *</span>
      </div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.execSum"
          :disabled="(!!deal.creditSum && !deal.execSum) || !isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Сумма кредита
        <span v-if="!deal.execSum"> *</span>
      </div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.creditSum"
          :disabled="(!!deal.execSum && !deal.creditSum) || !isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">Планируемая дата *</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="deal.plannedDate"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
          :minDate="minPlannedDate"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">Предварительный бюджет *</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.preliminaryBudget"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Источник *
      </div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.sourceType"
          :list="DealSourceType.forSelect()"
          class="col-span-2"
          placeholder="Выберите источник"
          @change="dealSourceTypeChange"
          :disabled="!isEditable"
        />
      </div>
      <div v-if="deal.sourceType === DealSourceType.ENTRY.id" class="col-span-1 text-gray-400">
        Канал источника
      </div>
      <div v-if="deal.sourceType === DealSourceType.ENTRY.id" class="col-span-2">
        <yo-select
          v-model="deal.sourceChannel"
          :disabled="true"
          :list="DealSourceChannel.forSelect()"
          class="col-span-2"
          placeholder="Канал источника"
        />
      </div>
      <div v-if="deal.sourceType === DealSourceType.AGENTS.id" class="col-span-1 text-gray-400">
        Агент
      </div>
      <div v-if="deal.sourceType === DealSourceType.AGENTS.id" class="col-span-2">
        <yo-select
            v-model="dealAgentId"
            :list="agents"
            class="col-span-2"
            option-key="name"
            placeholder="Выберите агента"
            value-key="id"
            @change="dealAgentChange"
            :disabled="!isEditable"
        />
      </div>
    </div>
    <!-- Контакты агента -->
    <agent-contacts-section v-if="dealAgentId"/>
    <!-- Контакты клиента -->
    <company-contacts-section />
    <!-- Контакты сделки -->
    <deal-contacts-section />
  </div>
</template>
<script>
import {mapGetters, mapMutations} from "vuex";
import YoSelect from "@/js/api/components/YoSelect.vue";
import {priceFilter} from "@/js/api/filters/filters";
import {IssuedPortal} from "@/js/api/Enums/EnumList";
import {DealSourceChannel, DealSourceType, CompanySourceType, DealClientType} from "@app/modules/CRM/Enum/EnumList";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import YoInputDropDownV2 from "@app/components/_ui/YoInputDropDownV2.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import InnSearch from "@app/components/InnSearch.vue";
import moment from "moment/moment";
import ApiAgentService from "@/js/api/AgentService";
import AgentContactsSection from "@app/modules/CRM/Deals/InfoBlock/AgentContactsSection.vue";
import CompanyContactsSection from "@app/modules/CRM/Deals/InfoBlock/CompanyContactsSection.vue";
import DealContactsSection from "@app/modules/CRM/Deals/InfoBlock/DealContactsSection.vue";

export default {
  name: "MainSection",
  components: {
    CompanyContactsSection,
    DealContactsSection,
    AgentContactsSection,
    InnSearch,
    YoDatePicker,
    YoInputDropDownV2,
    YoGroupedSelect,
    YoSelect
  },
  filters: {
    priceFilter,
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      agentBlueprint: 'deal/agentBlueprint',
      userId: 'user/id',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
    },
    minPlannedDate() {
      return moment(new Date()).format('YYYY-MM-DD')
    },
    isNewDeal() {
      return this.$route.name === 'crm-deal-create'
    },
    companyInn() {
      return this.$route.query.companyInn
    },
  },
  async created() {
    await this.loadAgents();
    if (this.isNewDeal) {
      if (this.$route.params.company) {
        this.deal.company = {...this.$route.params.company};
      }
      this.deal.title = this.$route.params.title ?? this.deal.title;
      this.deal.productType = this.$route.params.productType ?? this.deal.productType;
      this.deal.execSum = this.$route.params.execSum ?? this.deal.execSum;
      this.deal.purchaseLink = this.$route.params.purchaseLink ?? this.deal.purchaseLink;
      this.deal.purchaseNumber = this.$route.params.purchaseNumber ?? this.deal.purchaseNumber;
      this.deal.procurementObject = this.$route.params.procurementObject ?? this.deal.procurementObject;
      this.deal.responsibleUser.id = this.userId;
    }
    if (
        this.deal.sourceType === DealSourceType.AGENTS.id
        && !!this.deal.agents
        && this.deal.agents.length > 0
    ) {
      this.dealAgentId = this.deal.agents[0].agent_id;
    }
  },
  data() {
    return {
      DealSourceType,
      DealSourceChannel,
      IssuedPortal,
      companies: [],
      agents: [],
      sourceCompanyId: null,
      dealAgentId: null,
    }
  },
  methods: {
    ...mapMutations({
      fillDeal: 'deal/fillDeal',
      setCompanyInn: 'deal/setCompanyInn',
    }),
    async refresh() {
      this.$loader.show()
      await this.$server.get(`/company/${this.deal.company.entity.id}/broker/`).then(response => {
        const company = response.data.data
        const dealCompany = {
          ...this.deal.company,
          inn: company.inn,
          ogrn: company.ogrn,
          entity: {
            ...this.deal.company.entity,
            inn: company.inn,
            ogrn: company.ogrn,
            kpp: company.kpp,
            shortName: company.shortName,
            fullName: company.fullName,
            address: company.address?.str ?? null,
            registrationDate: company.registrationDate,
            director: {
              ...this.deal.company.entity.director,
              firstName: company.director.firstName ?? null,
              lastName: company.director.lastName ?? null,
              middleName: company.director.middleName ?? null,
              position: company.director.position ?? null,
              powerDocument: company.director.powerDocument ?? 'Устав',
            },
            founders: company.founders
          },
        }
        this.fillDeal({
          ...this.deal,
          company: dealCompany,
          clientType: company.source === CompanySourceType.BROKER.id
            ? DealClientType.NEW_CLIENT.id
            : (company.hasPaidDeal ? DealClientType.PAYMENT_PERFORMED.id : DealClientType.RETURNED_CLIENT.id)
        })
      }).finally(() => this.$loader.hide());
      this.$loader.hide()
    },
    async loadAgents() {
      this.agents = await ApiAgentService.get()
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
      const dealCompany = {
        ...this.deal.company,
        inn: company.inn,
        ogrn: company.ogrn,
        entity: {
          ...this.deal.company.entity,
          inn: company.inn,
          ogrn: company.ogrn,
          kpp: company.kpp,
          shortName: company.shortName,
          fullName: company.fullName,
          address: company.address?.str ?? null,
          registrationDate: company.registrationDate,
          director: {
            ...this.deal.company.entity.director,
            firstName: company.director.firstName ?? null,
            lastName: company.director.lastName ?? null,
            middleName: company.director.middleName ?? null,
            position: company.director.position ?? null,
            powerDocument: company.director.powerDocument ?? 'Устав',
          },
          founders: company.founders
        },
      }
      this.fillDeal({
        ...this.deal,
        company: dealCompany,
        clientType: company.source === CompanySourceType.BROKER.id
          ? DealClientType.NEW_CLIENT.id
          : (company.hasPaidDeal ? DealClientType.PAYMENT_PERFORMED.id : DealClientType.RETURNED_CLIENT.id)
      })
    },
    dealSourceTypeChange() {
      this.deal.sourceChannel = this.deal.sourceType === DealSourceType.ENTRY.id
          ? DealSourceChannel.MANAGER.id
          : null;
      this.dealAgentId = this.deal.sourceType === DealSourceType.AGENTS.id
          ? (this.agents[0]?.id ?? null)
          : null;
    },
    dealAgentChange() {
      const selectedAgent = {...this.agentBlueprint, agent_id: this.dealAgentId};
      this.deal.agents = [selectedAgent];
    },
  },
}
</script>
<style lang="scss" scoped>
.add-contact-button {
  color: rgb(var(--color-gray-400));
}

.add-phone-button {
  color: rgb(var(--color-gray-300));
  position: absolute;
  left: -1.2rem;
  cursor: pointer;
}

.remove-phone-button {
  color: rgb(var(--color-red-300));
  position: absolute;
  left: -1.2rem;
  cursor: pointer;
}

::v-deep(.company-link) {
  color: rgb(var(--color-black));

  & svg {
    height: 1rem;
  }
}

</style>
