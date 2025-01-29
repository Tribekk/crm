<template>
  <div>
    <search-company :value="deal.company.entity" @change="companyOnChange"/>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Расчетный счет
      </div>
      <div class="col-span-1 text-gray-400">БИК</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.company.entity.bank_bik"
          placeholder="БИК банка"
          @change="loadBankByBik"
        />
      </div>
      <div class="col-span-1 text-gray-400">Расчетный счет</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.company.entity.bank_account_number"
          placeholder="Расчетный счет"
        />
      </div>
      <div class="col-span-1 text-gray-400">Банк</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.company.entity.bank_name"
          :disabled="true"
          placeholder="Банк"
        />
      </div>
      <div class="col-span-1 text-gray-400">Корреспондентский счет</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.company.entity.bank_correspondent_account"
          :disabled="true"
          placeholder="Корреспондентский счет"
        />
      </div>
    </div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Данные подписанта
      </div>
      <div class="col-span-1 text-gray-400">Фамилия</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.company.entity.director.last_name"
          placeholder="Фамилия"
        />
      </div>
      <div class="col-span-1 text-gray-400">Имя</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.company.entity.director.first_name"
          placeholder="Имя"
        />
      </div>
      <div class="col-span-1 text-gray-400">Отчество</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.company.entity.director.middle_name"
          placeholder="Отчество"
        />
      </div>
      <div class="col-span-1 text-gray-400">Должность</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.company.entity.director.position"
          placeholder="Должность"
        />
      </div>
      <div class="col-span-1 text-gray-400">Документ, подтверждающий полномочия</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.company.entity.director.power_document"
          placeholder="Документ, подтверждающий полномочия"
        />
      </div>
    </div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Контакты
        <span v-tooltip="{content:'Создать новый контакт'}" class="pointer" @click="addContact">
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
          <yo-input
            v-model="contact.fio"
          />
        </div>
        <contact-values
          :collection-name="'phones'"
          :contact="contact"
          class="col-span-3"
          label="Раб. тел"
        >
          <template v-slot="props">
            <yo-phone v-model="props.item.value"/>
          </template>
        </contact-values>
        <contact-values
          :collection-name="'emails'"
          :contact="contact"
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
import {priceFilter} from "@app/util/filters";
import SvgMoreHorizontal from "@app/components/svg/SvgMoreHorizontal.vue";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import SearchCompany from "@app/modules/CRM/_components/SearchCompany.vue";

export default {
  name: "CompanySection",
  components: {
    SearchCompany,
    ContactValues,
    SvgMoreHorizontal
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
    if (this.isNewDeal && this.$route.params.company) {
      this.deal.company = {...this.$route.params.company};
    }
  },
  data() {
    return {
      companies: [],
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
    companyOnChange(company) {
      this.deal.company = {
        ...this.deal.company,
        entity: company
      }
    },
    loadBankByBik() {
      this.deal.company.entity = {
        ...this.deal.company.entity,
        bank_name: null,
        bank_correspondent_account: null,
      }
      this.$loader.show();
      this.$server.get('/bik/load?bik=' + this.deal.company.entity.bank_bik).then(response => {
        this.deal.company.entity = {
          ...this.deal.company.entity,
          bank_name: response.data.data.name,
          bank_correspondent_account: response.data.data.ks,
        }
      }).finally(() => this.$loader.hide());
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
