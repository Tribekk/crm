<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">Наименование сделки *</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.title"
          placeholder="Введите наименование"
        />
      </div>
      <div v-if="!!deal.note" class="col-span-1 text-gray-400">Примечание</div>
      <div v-if="!!deal.note" class="col-span-2">
        <span class="text-sm text-gray-400">{{ deal.note }}</span>
      </div>
      <div class="col-span-1 text-gray-400">
        Вид БГ *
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
        Сумма БГ
        <span v-if="!deal.creditSum"> *</span>
      </div>
      <div class="col-span-2">
        <yo-currency-input
            v-model="deal.execSum"
            :disabled="!!deal.creditSum"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Сумма кредита
        <span v-if="!deal.execSum"> *</span>
      </div>
      <div class="col-span-2">
        <yo-currency-input
            v-model="deal.creditSum"
            :disabled="!!deal.execSum"
        />
      </div>
      <div class="col-span-1 text-gray-400">Номер закупки *</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.purchaseNumber"
        />
      </div>
      <div class="col-span-1 text-gray-400">Тип БГ *</div>
      <div class="col-span-2">
        <yo-select
            v-model="deal.productPurpose"
            :list="dealProductPurpose"
            option-key="title"
            value-key="value"
        />
      </div>
      <div class="col-span-1 text-gray-400">Предмет *</div>
      <div class="col-span-2">
        <yo-input v-model="deal.procurementObject"/>
      </div>
      <div class="col-span-1 text-gray-400">Срок продукта *</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="deal.warrantyEndDate"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
        />
      </div>
      <div class="col-span-1 text-gray-400">ИНН бенефициара *</div>
      <div class="col-span-2">
        <inn-input v-model="deal.beneficiaryInn"/>
      </div>
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters, mapMutations} from "vuex";
import {priceFilter} from "@app/util/filters";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import {
  DealProductType
} from "@app/modules/CRM/Enum/EnumList";
import ApiListService from "@/js/api/List/ListService";

export default {
  name: "DealSection",
  components: {
    YoDatePicker,
    YoSelect,
    ContactValues,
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
    await this.loadLists()
    if (this.isNewDeal && this.$route.params.company) {
      this.deal.company = {...this.$route.params.company};
    }
  },
  data() {
    return {
      dealProductPurpose: [],
      DealProductType,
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
    loadLists() {
      ApiListService.dealProductPurpose().then(list => this.dealProductPurpose = list)
    },
  },
}
</script>
