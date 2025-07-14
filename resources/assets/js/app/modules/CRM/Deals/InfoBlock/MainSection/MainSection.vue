<template>
  <div>
    <company-search
      v-model="deal.company.entity.inn"
      @input="companyOnChange"
      :disabled="!isEditable"
      :auto-load="isNewDeal"
    />
    <div class="p-4 mt-2 grid grid-cols-3 gap-2 items-start">
      <div class="col-span-1 text-gray-400 flex items-center">Наименование компании *</div>
      <div class="col-span-2">
        <div class="flex items-center">
          <yo-input v-model="deal.company.entity.shortName" :disabled="true"/>
          <i
            v-if="deal.company.entity.shortName"
            v-clipboard="() => deal.company.entity.shortName"
            v-clipboard:success="()=>{$toast.success('Наименование скопировано')}"
            v-tooltip="{content:'Скопировать наименование'}"
            class="pi pi-copy cursor-pointer ml-1"
            @click.prevent
          />
        </div>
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
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">
        Сумма БГ
        <span v-if="!deal.creditSum"> *</span>
      </div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.execSum"
          :disabled="(!!deal.creditSum && !deal.execSum) || !isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">
        Сумма кредита
        <span v-if="!deal.execSum"> *</span>
      </div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.creditSum"
          :disabled="(!!deal.execSum && !deal.creditSum) || !isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Планируемая дата *</div>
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
      <div class="col-span-1 text-gray-400 flex items-center">Предвар бюджет *</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.preliminaryBudget"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">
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
      <template v-if="deal.sourceType === DealSourceType.ENTRY.id">
        <div class="col-span-1 text-gray-400 flex items-center">
          Не целевой
        </div>
        <div class="col-span-2">
          <yo-checkbox
            v-model="deal.notTargeted"
            class="col-span-2"
            :disabled="!isEditable"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">
          Канал источника
        </div>
        <div class="col-span-2">
          <yo-select
            v-model="deal.sourceChannel"
            :disabled="true"
            :list="DealSourceChannel.forSelect()"
            class="col-span-2"
            placeholder="Канал источника"
          />
        </div>
      </template>
    </div>
    <!-- Агент по сделке -->
    <agent-section v-if="deal.sourceType === DealSourceType.AGENTS.id" />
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
import {CompanySourceType, DealClientType, DealSourceChannel, DealSourceType} from "@app/modules/CRM/Enum/EnumList";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import YoInputDropDownV2 from "@app/components/_ui/YoInputDropDownV2.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import CompanySearch from "@app/components/InnSearch/CompanySearch.vue";
import moment from "moment/moment";
import AgentContactsSection from "@app/modules/CRM/Deals/InfoBlock/MainSection/AgentContactsSection.vue";
import CompanyContactsSection from "@app/modules/CRM/Deals/InfoBlock/MainSection/CompanyContactsSection.vue";
import DealContactsSection from "@app/modules/CRM/Deals/InfoBlock/MainSection/DealContactsSection.vue";
import AgentSection from "@app/modules/CRM/Deals/InfoBlock/MainSection/AgentSection.vue";

export default {
  name: "MainSection",
  components: {
    AgentSection,
    CompanyContactsSection,
    DealContactsSection,
    AgentContactsSection,
    CompanySearch,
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
  data() {
    return {
      DealSourceType,
      DealSourceChannel,
      IssuedPortal,
      dealAgentId: null,
    }
  },
  methods: {
    ...mapMutations({
      fillDeal: 'deal/fillDeal',
      setCompanyInn: 'deal/setCompanyInn',
    }),
    // TODO: INN UPDATE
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
            address: company.address ?? null,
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
    companyOnChange(value) {
      const company = {
        inn: value.inn,
        ogrn: value.ogrn,
        entity: { ...value, id: (this.deal.company?.entity?.id ?? null) }
      };
      const clientType = value.source !== CompanySourceType.CRM_COMPANY.id
        ? DealClientType.NEW_CLIENT.id
        : (value.hasPaidDeal ? DealClientType.PAYMENT_PERFORMED.id : DealClientType.RETURNED_CLIENT.id)
      this.fillDeal({...this.deal, company, clientType})
    },
    dealSourceTypeChange() {
      this.deal.sourceChannel = this.deal.sourceType === DealSourceType.ENTRY.id
          ? DealSourceChannel.MANAGER.id
          : null;
      this.dealAgentId = this.deal.sourceType === DealSourceType.AGENTS.id
          ? (this.agents[0]?.id ?? null)
          : null;
    },
  },
  watch: {
    'deal.company.inn': {
      immediate: true,
      async handler(inn) {
        if (!this.isNewDeal) return
        console.log('ИНН')
        console.log(this.deal.company.inn)
      }
    }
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
