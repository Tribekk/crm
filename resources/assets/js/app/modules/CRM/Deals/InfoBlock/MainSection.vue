<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Сделка
        <div class="mt-2 text-right">
          <yo-button
            class-list="btn-danger btn-sm"
            label="Удалить сделку"
            @click="deleteDealConfirm"
          />
        </div>
      </div>
      <div class="col-span-1 text-gray-400">ИНН *</div>
      <div class="col-span-2">
        <inn-search v-model="deal.company.entity.inn" @update="innUpdate" />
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
          <div v-if="deal.company.entity.brokerId" class="text-right">
            <router-link :to="{name: 'broker-company', params: { id: deal.company.entity.brokerId }}" target='_blank'>
              Показать компанию
            </router-link>
          </div>
        </template>
      </div>
      <div class="col-span-1 text-gray-400">Сумма БГ *</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.execSum"
        />
      </div>
      <div class="col-span-1 text-gray-400">Сумма кредита *</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.creditSum"
        />
      </div>
      <div class="col-span-1 text-gray-400">Планируемая дата *</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="deal.plannedDate"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
        />
      </div>
      <div class="col-span-1 text-gray-400">Бюджет (предварительный) *</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.preliminaryBudget"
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

      <div class="col-span-1 text-gray-400">Срок продукта</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="deal.warrantyEndDate"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
        />
      </div>

      <div class="col-span-1 text-gray-400">
        Ответственный
      </div>
      <div class="col-span-2">
        <yo-grouped-select
          v-model="deal.responsibleUser.id"
          :list="assignableUsers"
          class="col-span-2"
          group-by-path="department.id"
          group-by-title-path="department.title"
          option-key="fio"
          placeholder="Выберите ответственного"
          value-key="id"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Тип клиента
      </div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.clientType"
          :list="DealClientType.forSelect()"
          class="col-span-2"
          placeholder="Выберите тип клиента"
        />
      </div>
      <div class="col-span-1 text-gray-400">Номер закупки</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.purchaseNumber"
        />
      </div>

      <div class="col-span-1 text-gray-400">ИНН бенефициара</div>
      <div class="col-span-2">
        <inn-input v-model="deal.beneficiaryInn"/>
      </div>
      <div class="col-span-1 text-gray-400">Объект закупки</div>
      <div class="col-span-2">
        <yo-input v-model="deal.procurementObject"/>
      </div>
      <div class="col-span-1 text-gray-400">
        Вид БГ
      </div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.productType"
          :list="DealProductType.forSelect()"
          class="col-span-2"
          placeholder="Выберите вид"
        />
      </div>

      <div class="col-span-1 text-gray-400">
        Банк/портал выдачи
      </div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.issuedChannel"
          :list="DealIssuedChannel.forSelect()"
          class="col-span-2"
          placeholder="Выберите канал"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        ЛК выдачи
      </div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.profileType"
          :list="DealProfileType.forSelect()"
          class="col-span-2"
          placeholder="Выберите ЛК"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Менеджер
      </div>
      <div class="col-span-2">
        <yo-grouped-select
          v-model="deal.manager.id"
          :list="assignableUsers"
          class="col-span-2"
          group-by-path="department.id"
          group-by-title-path="department.title"
          option-key="fio"
          placeholder="Выберите менеджера"
          value-key="id"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Отдел
      </div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.department.id"
          :list="departments"
          class="col-span-2"
          option-key="title"
          placeholder="Выберите отдел"
          value-key="id"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Была в отделе аналитики
      </div>
      <div class="col-span-2">
        <yo-checkbox
          v-model="deal.hasBeenInAnalytics"
        />
      </div>
      <div class="col-span-1 text-gray-400">Причина отказа</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.refusalReason"
          placeholder="Введите причину отказа"
        />
      </div>
    </div>

    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Агенты
        <span v-tooltip="{content:'Добавить агента к сделке'}" class="pointer" @click="addAgent">
          <i class="pi pi-plus-circle text-lg mr-2"/>
        </span>
      </div>
      <template v-for="(agent, i) in deal.agents">
        <div
          :class="{'opacity-25': !!agent.removable}"
          class="col-span-3 grid grid-cols-3 gap-2"
        >
          <hr v-if="i !== 0" class="col-span-3 my-3">
          <div class="col-span-1 text-gray-400">Агент</div>
          <div class="col-span-2">
            <yo-select
              v-model="agent.agent_id"
              :list="availableAgentUsers(agent.agent_id)"
              class="col-span-2"
              option-key="fio"
              placeholder="Выберите агента"
              value-key="id"
            />
          </div>
          <div class="col-span-1 text-gray-400">Комиссия</div>
          <div class="col-span-2">
            <yo-currency-input
              v-model="agent.commission"
            />
          </div>
          <div class="col-span-1 text-gray-400">Статус оплаты</div>
          <div class="col-span-2">
            <yo-select
              v-model="agent.payment_status"
              :list="DealAgentPaymentStatus.forSelect()"
              class="col-span-2"
              placeholder="Выберите статус"
            />
          </div>
        </div>
        <div class="col-span-1 text-gray-400"></div>
        <div class="col-span-2 text-right">
          <span v-if="!agent.removable" v-tooltip="{content:'Удалить агента из сделки'}">
            <yo-button
              class-list="btn btn-sm btn-outline-danger"
              label="Удалить"
              @click="toggleRemovableAgent(agent)"
            />
          </span>
          <span v-else v-tooltip="{content:'Восстановить агента'}">
            <yo-button
              class-list="btn btn-sm btn-outline-danger"
              label="Восстановить"
              @click="toggleRemovableAgent(agent)"
            />
          </span>
        </div>
      </template>
    </div>

    <div class="p-4 mt-2 grid grid-cols-4 gap-2">
      <div class="text-xl text-gray-400 col-span-3">
        Комиссия
      </div>
      <div class="col-span-2 text-gray-400">Тариф на банк/портал</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.commission.rate"
        />
      </div>
      <div class="col-span-2 text-gray-400">Сумма комиссионного вознаграждения</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.commission.commission"
          @change="commissionOnChange"
        />
      </div>
      <div class="col-span-2 text-gray-400">Ананас</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.commission.budget"
          @change="commissionOnChange"
        />
      </div>
      <div class="col-span-2 text-gray-400">Бюджет на компанию</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.commission.budgetCompany"
          :disabled="true"
        />
      </div>
      <div class="col-span-2 text-gray-400">Статус оплаты ананаса</div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.commission.budgetPaymentStatus"
          :list="DealBudgetPaymentStatus.forSelect()"
          class="col-span-2"
          placeholder="Выберите статус"
        />
      </div>
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters, mapMutations} from "vuex";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {priceFilter} from "@app/util/filters";
import {IssuedPortal} from "@/js/api/Enums/EnumList";
import {
  DealAgentPaymentStatus,
  DealBudgetPaymentStatus,
  DealClientType,
  DealIssuedChannel,
  DealProductType,
  DealProfileType,
  DealSourceChannel,
  DealSourceType
} from "@app/modules/CRM/Enum/EnumList";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import YoInputDropDownV2 from "@app/components/_ui/YoInputDropDownV2.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import InnSearch from "@app/components/InnSearch.vue";

export default {
  name: "MainSection",
  components: {
    InnSearch,
    YoDatePicker,
    YoInputDropDownV2,
    ContactValues,
    YoGroupedSelect,
    YoSelect
  },
  filters: {
    priceFilter,
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      isNewDeal: 'deal/isNewDeal',
      board: 'deal/board',
      assignableUsers: 'deal/assignableUsers',
      agentUsers: 'deal/agentUsers',
      isDealModified: 'deal/isDealModified',
      departments: 'departments',
      userId: 'user/id',
    }),
    isNewDeal() {
      return this.$route.name === 'crm-new-deal'
    },
  },
  async created() {
    if (this.isNewDeal && this.$route.params.company) {
      this.deal.company = {...this.$route.params.company};
    }
    if (this.isNewDeal) {
      this.deal.responsibleUser.id = this.userId;
    }
    await this.loadAssignableUsers();
    await this.loadAgentUsers();
  },
  data() {
    return {
      DealClientType,
      DealSourceType,
      DealSourceChannel,
      DealIssuedChannel,
      DealProfileType,
      DealAgentPaymentStatus,
      DealBudgetPaymentStatus,
      DealProductType,
      IssuedPortal,
      companies: [],
      sourceCompanyId: null,
    }
  },
  methods: {
    ...mapMutations({
      fillDeal: 'deal/fillDeal',
      resetCompany: 'deal/resetCompany',
      addAgentFromBlueprint: 'deal/addAgentFromBlueprint',
      addContactFromBlueprint: 'deal/addContactFromBlueprint',
      deleteEntityContactByIndex: 'deal/deleteEntityContactByIndex',
      resetDealToOriginal: 'deal/resetDealToOriginal',
    }),
    ...mapActions({
      loadAssignableUsers: 'deal/loadAssignableUsers',
      loadAgentUsers: 'deal/loadAgentUsers',
      deleteDeal: 'deal/deleteDeal',
      toggleRemovableAgent: 'deal/toggleRemovableAgent',
    }),
    innUpdate(companies) {
      if (companies.length === 0) return;
      this.companies = companies.filter(item => item.source === 'CRM_COMPANY')
      if (this.companies.length === 0) {
        this.companies = companies;
      }
      const company = this.companies.find(item => item.source === 'CRM_COMPANY');
      if (company) {
        this.sourceCompanyId = company.id;
      } else {
        this.sourceCompanyId = this.companies[0].id;
      }
      this.selectCompany();
    },
    selectCompany() {
      const company = this.companies.find(c => c.id === this.sourceCompanyId);
      this.deal.company = {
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
          address: company.address,
          director: {
            ...this.deal.company.entity.director,
            firstName: company.director.firstName ?? null,
            lastName: company.director.lastName ?? null,
            middleName: company.director.middleName ?? null,
            position: company.director.position ?? null,
            powerDocument: company.director.powerDocument ?? 'Устав',
          }
        },
      }
    },
    availableAgentUsers(agentId) {
      const selectedAgents = this.deal.agents.filter(a => !!a.agent_id && a.agent_id !== agentId).map(a => a.agent_id);
      return this.agentUsers.filter(a => !selectedAgents.includes(a.id));
    },
    addAgent() {
      this.addAgentFromBlueprint()
    },
    dealSourceTypeChange() {
      this.deal.sourceChannel = this.deal.sourceType === DealSourceType.ENTRY.id ? DealSourceChannel.MANAGER.id : null;
    },
    companyOnChange(company) {
      this.deal.company = {
        ...this.deal.company,
        entity: company
      }
    },
    commissionOnChange() {
      this.deal.commission = {
        ...this.deal.commission,
        budgetCompany: this.deal.commission.commission + this.deal.commission.budget
      };
    },
    addContact() {
      this.addContactFromBlueprint()
    },
    deleteContact(index) {
      this.deleteEntityContactByIndex(index)
    },
    detachCompany() {
      this.resetCompany()
    },
    deleteDealConfirm() {
      return ConfirmModal.show({
        title: 'Удаление сделки',
        message: `Вы уверены, что хотите удалить сделку "${this.deal.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          this.deleteDeal(this.deal.id);
          this.$toast.success('Сделка успешно удалена');
          ConfirmModal.hide();
          this.$router.push({
            name: 'crm-deal-board',
            params: {id: this.deal.board.id},
          });
        },
      })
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
