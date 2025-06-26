<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">
        Ответственный *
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
          :disabled="!isEditable"
          @input="responsibleUserOnchange"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Отдел *
      </div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.department.id"
          :list="departments"
          class="col-span-2"
          option-key="title"
          placeholder="Выберите отдел"
          value-key="id"
          disabled="true"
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
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Тип клиента *
      </div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.clientType"
          :list="DealClientType.forSelect()"
          class="col-span-2"
          placeholder="Выберите тип клиента"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Портал выдачи
      </div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.issuedChannel"
          :list="DealIssuedChannel.forSelect()"
          class="col-span-2"
          placeholder="Выберите канал"
          :disabled="!isEditable"
          @change="issuedChannelOnChange"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Банк выдачи
      </div>
      <div class="col-span-2">
        <textarea
          v-model="deal.issuedBank"
          :disabled="!isEditable"
          class="form-control mt-2 w-full"
          row="2"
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
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Была в отделе аналитики
      </div>
      <div class="col-span-2">
        <yo-checkbox
          v-model="deal.hasBeenInAnalytics"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Причина отказа
        <span v-if="deal.board.type === 'INACTIVE_CLIENTS'">  *</span>
      </div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.refusalReason"
          placeholder="Введите причину отказа"
          :disabled="!isEditable"
        />
      </div>
    </div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Агенты
        <span v-if="isEditable" v-tooltip="{content:'Добавить агента к сделке'}" class="pointer" @click="addAgent">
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
            <agent-select
              v-model="agent.agent_id"
              :options="availableAgents(agent.agent_id)"
              @change="id => changeAgent(i ,id)"
              :disabled="!isEditable"
            />
          </div>
          <div class="col-span-1 text-gray-400">Комиссия</div>
          <div class="col-span-2">
            <yo-currency-input
              v-model="agent.commission"
              :disabled="!isEditable"
            />
          </div>
          <div class="col-span-1 text-gray-400">Статус оплаты</div>
          <div class="col-span-2">
            <yo-select
              v-model="agent.payment_status"
              :list="DealAgentPaymentStatus.forSelect()"
              class="col-span-2"
              placeholder="Выберите статус"
              :disabled="!isEditable"
            />
          </div>
        </div>
        <div class="col-span-1 text-gray-400"></div>
        <div class="col-span-2 text-right">
          <template v-if="isEditable">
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
          </template>
        </div>
      </template>
    </div>
    <div class="p-4 mt-2 grid grid-cols-4 gap-2">
      <div class="text-xl text-gray-400 col-span-4 flex items-center gap-2 justify-space-between">
        Комиссия
        <span v-if="isEditable" v-tooltip="{content:'Пересчитать'}" class="pointer" @click="recalculate">
          <i class="pi pi-refresh text-lg mr-2"/>
        </span>
      </div>
      <div class="col-span-2 text-gray-400">Тариф на банк/портал</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.commission.rate"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-2 text-gray-400">Сумма комиссионного вознаграждения</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.commission.commission"
          @change="commissionOnChange"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-2 text-gray-400">Статус оплаты кв</div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.commission.commissionPaymentStatus"
          :list="DealCommissionPaymentStatus.forSelect()"
          class="col-span-2"
          placeholder="Выберите статус"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-2 text-gray-400">Ананас</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.commission.budget"
          @change="commissionOnChange"
          :disabled="!isEditable || !$store.getters['user/hasPermission']('deal.write.commission.budget')"
        />
      </div>
      <div class="col-span-2 text-gray-400">Бюджет на компанию</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.commission.budgetCompany"
          :disabled="true"
        />
      </div>
      <div class="col-span-2 text-gray-400">Дата оплаты ананаса</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="deal.commission.budgetPaidFor"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
          :disabled="!isEditable || !$store.getters['user/hasPermission']('deal.write.commission.budgetPaidFor')"
        />
      </div>
    </div>
    <div v-if="!isNewDeal" class="p-4 mt-2 grid grid-cols-4 gap-2">
      <div class="text-xl text-gray-400 col-span-3">
        Статистика
      </div>
      <div class="col-span-2 text-gray-400">В работе, дн.</div>
      <div class="col-span-2">
        {{ dealStatistics.dayInWork }}
      </div>
      <div class="col-span-2 text-gray-400">Кол-во примечаний</div>
      <div class="col-span-2">
        {{ dealStatistics.numberOfNotes }}
      </div>
      <div class="col-span-2 text-gray-400">Время работы аналитика</div>
      <div class="col-span-2">
        {{ dealStatistics.timeSpent }}
      </div>
      <div class="col-span-2 text-gray-400">Учтённое время работы</div>
      <div class="col-span-2">
        {{ dealStatistics.countedTimeSpent }}
      </div>
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters, mapMutations} from "vuex";
import {priceFilter} from "@/js/api/filters/filters";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import {
  DealClientType,
  DealIssuedChannel,
  DealProfileType,
  DealCommissionPaymentStatus,
  DealAgentPaymentStatus,
} from "@app/modules/CRM/Enum/EnumList";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import ApiAgentService from "@/js/api/AgentService";
import CrmService from "@/js/api/CRM/CrmService";
import moment from "moment/moment";
import AgentSelect from "@/js/api/components/AgentSelect.vue";

export default {
  name: "StatisticsSection",
  components: {
    AgentSelect,
    YoDatePicker,
    YoSelect,
    YoGroupedSelect,
  },
  filters: {
    priceFilter,
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      assignableUsers: 'deal/assignableUsers',
      departments: 'departments',
      dealStatistics: 'deal/dealStatistics',
    }),
    isEditable() {
      if (!this.$store.getters['user/hasPermission']('deal.write')) {
        return false;
      }
      if (this.$store.getters['user/hasPermission']('deal.write.statisticsByMonth')) {
        return true;
      }
      return moment(new Date()).month() === moment(this.deal.createdAt).month()
        && moment(new Date()).year() === moment(this.deal.createdAt).year()
    },
    isNewDeal() {
      return this.$route.name === 'crm-deal-create'
    },
  },
  async created() {
    await this.loadAgents();
    await this.loadDealStatistics();
  },
  data() {
    return {
      agents: [],
      DealClientType,
      DealIssuedChannel,
      DealProfileType,
      DealCommissionPaymentStatus,
      DealAgentPaymentStatus,
    }
  },
  methods: {
    ...mapMutations({
      addAgentFromBlueprint: 'deal/addAgentFromBlueprint',
      fillDeal: 'deal/fillDeal',
    }),
    ...mapActions({
      toggleRemovableAgent: 'deal/toggleRemovableAgent',
      loadDealStatistics: 'deal/loadDealStatistics',
      loadDeal: 'deal/loadDeal',
    }),
    async loadAgents() {
      this.agents = await ApiAgentService.get()
    },
    commissionOnChange() {
      this.deal.commission = {
        ...this.deal.commission,
        budgetCompany: this.deal.commission.commission + this.deal.commission.budget
      };
    },
    issuedChannelOnChange() {
      if (!!this.deal.issuedBank) return
      this.fillDeal({ ...this.deal, issuedBank: (DealIssuedChannel.from(this.deal.issuedChannel)).title})
    },
    availableAgents(agentId) {
      const selectedAgents = this.deal.agents.filter(a => !!a.agent_id && a.agent_id !== agentId).map(a => a.agent_id);
      return this.agents.filter(a => !selectedAgents.includes(a.id));
    },
    addAgent() {
      this.addAgentFromBlueprint()
    },
    changeAgent(i, agentId) {
      this.deal.agents.splice(i, 1, {
        agent_id: agentId,
        commission: 0,
        payment_status: DealAgentPaymentStatus.NOT.id,
        contacts: [],
      })
    },
    responsibleUserOnchange(userId) {
      const user = this.assignableUsers.find(item => item.id === userId)
      if (!user) return
      this.fillDeal({
        ...this.deal,
        department: { ...user.department }
      })
    },
    async recalculate() {
      await CrmService.recalculateDeal(this.deal.id)
      await this.loadDeal(this.deal.id)
    },
  },
}
</script>
