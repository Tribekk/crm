<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Сделка
        <div class="mt-2 text-right">
          <yo-button
            @click="deleteDealConfirm"
            label="Удалить сделку"
            class-list="btn-danger btn-sm"
          />
        </div>
      </div>
      <div class="col-span-1 text-gray-400">Наименование</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.title"
          placeholder="Введите наименование"
        />
      </div>
      <div class="col-span-1 text-gray-400" v-if="!!deal.note">Примечание</div>
      <div class="col-span-2" v-if="!!deal.note">
        <span class="text-sm text-gray-400">{{ deal.note }}</span>
      </div>
      <div class="col-span-1 text-gray-400">
        Ответственный
      </div>
      <div class="col-span-2">
        <yo-grouped-select
          v-model="deal.responsibleUser.id"
          :list="assignableUsers"
          group-by-path="department.id"
          group-by-title-path="department.title"
          value-key="id"
          option-key="fio"
          class="col-span-2"
          placeholder="Выберите ответственного"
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
      <div class="col-span-1 text-gray-400">Сумма БГ</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.execSum"
        />
      </div>
      <div class="col-span-1 text-gray-400">Сумма кредита</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="deal.creditSum"
        />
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
        Источник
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
          :list="DealSourceChannel.forSelect()"
          class="col-span-2"
          placeholder="Канал источника"
          :disabled="true"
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
          group-by-path="department.id"
          group-by-title-path="department.title"
          value-key="id"
          option-key="fio"
          class="col-span-2"
          placeholder="Выберите менеджера"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Отдел
      </div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.department.id"
          :list="departments"
          value-key="id"
          option-key="title"
          class="col-span-2"
          placeholder="Выберите отдел"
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
        <span @click="addAgent" class="pointer" v-tooltip="{content:'Добавить агента к сделке'}">
          <i class="pi pi-plus-circle text-lg mr-2"/>
        </span>
      </div>
      <template v-for="(agent, i) in deal.agents">
        <div
          class="col-span-3 grid grid-cols-3 gap-2"
          :class="{'opacity-25': !!agent.removable}"
        >
          <hr v-if="i !== 0" class="col-span-3 my-3">
          <div class="col-span-1 text-gray-400">Агент</div>
          <div class="col-span-2">
            <yo-select
              v-model="agent.agent_id"
              :list="availableAgentUsers(agent.agent_id)"
              class="col-span-2"
              placeholder="Выберите агента"
              value-key="id"
              option-key="fio"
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
              @click="toggleRemovableAgent(agent)"
              label="Удалить"
              class-list="btn btn-sm btn-outline-danger"
            />
          </span>
          <span v-else v-tooltip="{content:'Восстановить агента'}">
            <yo-button
              @click="toggleRemovableAgent(agent)"
              label="Восстановить"
              class-list="btn btn-sm btn-outline-danger"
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

    <search-company :value="deal.company.entity" @change="companyOnChange"/>

    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Контакты
        <span @click="addContact" class="pointer" v-tooltip="{content:'Создать новый контакт'}">
          <i class="pi pi-plus-circle text-lg mr-2"/>
        </span>
      </div>
      <template
        v-for="(contact, index) in deal.company.entity.contacts"
      >
        <div class="col-span-3 text-right">
          <v-dropdown :placement="'bottom-end'" class="inline-block">
            <a class="dropdown-toggle w-5 h-5 block">
              <svg-more-horizontal color="gray" width="14"/>
            </a>
            <template #popper>
              <div class="dropdown-menu">
                <div class="dropdown-content">
                  <div
                    @click="deleteContact(index)"
                    class="dropdown-item cursor-pointer"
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
          <yo-input
            v-model="contact.fio"
          />
        </div>
        <contact-values
          :contact="contact"
          :collection-name="'phones'"
          class="col-span-3"
          label="Раб. тел"
        >
          <template v-slot="props">
            <yo-phone v-model="props.item.value"/>
          </template>
        </contact-values>
        <contact-values
          :contact="contact"
          :collection-name="'emails'"
          class="col-span-3"
          label="Email"
        >
          <template v-slot="props">
            <yo-input v-model="props.item.value" type="email"/>
          </template>
        </contact-values>
        <hr class="col-span-3 my-3">
      </template>
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters, mapMutations} from "vuex";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {priceFilter} from "@app/util/filters";
import YoOgrn from "@app/components/_ui/Specific/YoOgrn.vue";
import {IssuedPortal} from "@/js/api/Enums/EnumList";
import {
  DealClientType,
  DealProductType,
  DealSourceType,
  DealSourceChannel,
  DealIssuedChannel,
  DealProfileType,
  DealAgentPaymentStatus,
  DealBudgetPaymentStatus
} from "@app/modules/CRM/Enum/EnumList";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import SvgMoreHorizontal from "@app/components/svg/SvgMoreHorizontal.vue";
import SvgLink from "@app/components/svg/SvgLink.vue";
import SvgXCircle from "@app/components/svg/SvgXCircle.vue";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import SvgShare from "@app/components/svg/SvgShare.vue";
import YoInputDropDownV2 from "@app/components/_ui/YoInputDropDownV2.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import SearchCompany from "@app/modules/CRM/_components/SearchCompany.vue";
import BanksDirectoryService from "@/js/api/Directories/BanksDirectoryService";

export default {
  name: "MainSection",
  components: {
    SearchCompany,
    YoInputDropDownV2,
    SvgShare,
    ContactValues, SvgXCircle, SvgLink, SvgMoreHorizontal, YoGroupedSelect, YoOgrn, YoSelect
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
    }),
    isNewDeal() {
      return this.$route.name === 'crm-new-deal'
    },
  },
  async created() {
    await this.loadDirectoryBanks();
    if (this.isNewDeal && this.$route.params.company) {
      this.deal.company = {...this.$route.params.company};
    }
    this.loadAssignableUsers();
    this.loadAgentUsers();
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
      directoryBanks: [],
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
    async loadDirectoryBanks() {
      this.directoryBanks = await BanksDirectoryService.index();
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
<style scoped lang="scss">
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
