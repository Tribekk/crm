<template>
  <div class="lead-box flex flex-col overflow-y-auto">
    <div class="flex-grow-1">
      <div class="p-4 bg-primary">
        <div class="text-xl deal-title">{{ deal.title }}</div>
        <div
          v-if="deal.id"
          class="mt-2"
        >
          #{{ deal.id }}
        </div>
        <div class="mt-2">
          {{ board.title }}
        </div>
        <div>
          <yo-select
            v-model="deal.state"
            :list="states"
          />
        </div>
      </div>

      <div class="p-4 mt-2 grid grid-cols-3 gap-2">
        <div class="text-xl text-gray-400 col-span-3">
          Сделка
        </div>
        <div class="col-span-1 text-gray-400">Наименование</div>
        <div class="col-span-2">
          <yo-input
            v-model="deal.title"
            placeholder="Введите наименование"
          />
        </div>
        <div class="col-span-1 text-gray-400">
          Отв-ный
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
        <div class="col-span-1 text-gray-400">Бюджет на компанию</div>
        <div class="col-span-2">
          <yo-currency-input
            v-model="deal.budgetCompany"
          />
        </div>
        <div class="col-span-1 text-gray-400">Бюджет на агента</div>
        <div class="col-span-2">
          <yo-currency-input
            v-model="deal.budgetAgent"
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

      <div class="p-4">
        <hr>
      </div>

      <div class="p-4 mt-2 grid grid-cols-3 gap-2">
        <div class="text-xl text-gray-400 col-span-3">
          Компания
        </div>
        <div class="col-span-1 text-gray-400">Наименование</div>
        <div class="col-span-2">
          <yo-input
            v-model="deal.company.entity.fullName"
            placeholder="Введите наименование"
          />
        </div>
        <div class="col-span-1 text-gray-400">ИНН</div>
        <div class="col-span-2">
          <yo-inn
            v-model="deal.company.entity.inn"
            placeholder="Введите ИНН"
          />
        </div>
        <div class="col-span-1 text-gray-400">ОГРН</div>
        <div class="col-span-2">
          <yo-ogrn
            v-model="deal.company.entity.ogrn"
            placeholder="Введите ОГРН"
          />
        </div>
        <div class="col-span-1 text-gray-400">Раб. тел</div>
        <div class="col-span-2">
          <yo-phone
            v-model="deal.company.entity.contactPhone"
            placeholder="Введите номер телефона"
          />
        </div>
        <div class="col-span-1 text-gray-400">Email</div>
        <div class="col-span-2">
          <yo-input
            v-model="deal.company.entity.contactEmail"
            type="email"
            placeholder="Введите email"
          />
        </div>
        <div class="col-span-1 text-gray-400">Веб сайт</div>
        <div class="col-span-2">
          <yo-input
            v-model="deal.company.entity.contactSite"
            placeholder="Введите сайт"
          />
        </div>
      </div>

      <div class="p-4">
        <hr>
      </div>

      <div class="p-4 mt-2 grid grid-cols-3 gap-2">
        <div class="text-xl text-gray-400 col-span-3">
          Контакты
        </div>
        <div class="col-span-3">
          <span
            @click="addContact"
            class="pointer"
          >
            <svg-circle-plus class="add-contact-button"/>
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
          <div class="col-span-1 text-gray-400">
            Должность
          </div>
          <div class="col-span-2">
            <yo-input
              v-model="contact.position"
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
    <div class="p-4">
      <yo-button
        @click="saveDeal"
        label="Сохранить"
        class-list="btn-sm"
      />
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters, mapMutations} from "vuex";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {priceFilter} from "@app/util/filters";
import YoOgrn from "@app/components/_ui/Specific/YoOgrn.vue";
import CrmService from "@/js/api/CRM/CrmService";
import {DealClientType, DealSourceType, DealProductType} from "@app/modules/CRM/Enum/EnumList";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import {handleRequestException} from "@app/util/helper";
import SvgCirclePlus from "@app/components/svg/SvgCirclePlus.vue";
import SvgMoreHorizontal from "@app/components/svg/SvgMoreHorizontal.vue";
import SvgLink from "@app/components/svg/SvgLink.vue";
import SvgXCircle from "@app/components/svg/SvgXCircle.vue";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";

export default {
  name: "InfoBlock",
  components: {ContactValues, SvgXCircle, SvgLink, SvgMoreHorizontal, SvgCirclePlus, YoGroupedSelect, YoOgrn, YoSelect},
  filters: {
    priceFilter,
  },
  computed: {
    ...mapGetters({
      deal: 'crm/deal',
      board: 'crm/board',
      isDealHasCompany: 'crm/isDealHasCompany',
      assignableUsers: 'crm/assignableUsers',
      departments: 'departments',
    }),
    states() {
      return this.board.states.map(item => ({label: item.title, value: item.id}));
    },
    isNewDeal() {
      return this.deal.id === undefined;
    },
  },
  created() {
    this.loadAssignableUsers();
  },
  data() {
    return {
      DealClientType,
      DealSourceType,
      DealProductType,
    }
  },
  methods: {
    ...mapMutations({
      fillDeal: 'crm/fillDeal',
      addContactFromBlueprint: 'crm/addContactFromBlueprint',
      deleteEntityContactByIndex: 'crm/deleteEntityContactByIndex',
    }),
    ...mapActions({
      loadDeals: 'crm/loadDealsForBoard',
      loadAssignableUsers: 'crm/loadAssignableUsers',
      loadDealHistory: 'crm/loadDealHistory',
    }),
    async saveDeal() {
      try {
        if (this.isNewDeal) {
          const deal = await CrmService.createDeal(this.deal)
          this.fillDeal(deal)
          await this.$router.replace({name: 'board', params: {id: this.board.id}, query: {dealId: deal.id}})
        } else {
          const deal = await CrmService.updateDeal(this.deal.id, this.deal)
          this.fillDeal(deal)
        }
      } catch (e) {
        return handleRequestException(e, this.$toast, true)
      }
      this.$toast.success('Успешно')
      await this.loadDeals(this.board.id)
      await this.loadDealHistory();
    },
    addContact() {
      this.addContactFromBlueprint()
    },
    deleteContact(index) {
      this.deleteEntityContactByIndex(index)
    },
    addEmptyPhoneToContact(contact) {
      contact.phones.push({value: null})
    },
    deletePhoneFromContact(contact, index) {
      contact.phones.splice(index, 1)
    },
    shouldDisplayAddPhoneToContactButton(index) {
      return index === 0
    },
    shouldDisplayDeletePhoneFromContactButton(index) {
      return index > 0
    }
  }
}
</script>
<style scoped lang="scss">
.lead-box {
  flex-basis: 450px;
  min-width: 450px;
  height: 100%;
}

@media (max-width: 480px) {
  .lead-box {
    height: auto;
  }
}

::v-deep(.yo-input) input,
::v-deep(.yo-currency-input) input,
input[type=text] {
  outline: none;
  border-top: none;
  box-shadow: none;
  border-bottom-width: 1px;
  border-left: none;
  border-right: none;
  border-radius: 0;
  padding: .8rem .2rem;
  height: 1.4rem;
}

::v-deep(.yo-select) select,
select {
  height: 1.6rem;
  padding: .1rem .6rem;
}

.deal-title {
  min-height: 1rem;
  line-height: 1rem;
}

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

</style>
