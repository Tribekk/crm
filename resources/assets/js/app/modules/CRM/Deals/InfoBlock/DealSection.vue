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
      <div v-if="!!deal.paidFor" class="col-span-1 text-gray-400">Дата оплаты *</div>
      <div v-if="!!deal.paidFor" class="col-span-2">
        <yo-date-picker
          v-model="deal.paidFor"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
          :disabled="true"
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
      <div class="col-span-1 text-gray-400">Тип БГ *</div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.productPurpose"
          :list="dealProductPurpose"
          option-key="title"
          value-key="value"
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
      <div class="col-span-1 text-gray-400">
        Ссылка на закупку
        <span v-if="!deal.purchaseContractNumber">*</span>
      </div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.purchaseLink"
          @change="loadPurchase"
          :disabled="!!deal.purchaseContractNumber"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Номер договора
        <span v-if="!deal.purchaseLink">*</span>
      </div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.purchaseContractNumber"
          :disabled="!!deal.purchaseLink"
        />
      </div>
      <div v-if="!!deal.purchaseNumber" class="col-span-1 text-gray-400">Номер закупки *</div>
      <div v-if="!!deal.purchaseNumber" class="col-span-2">
        <yo-input
          v-model="deal.purchaseNumber"
          :disabled="true"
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
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Заказчик
      </div>
      <div class="col-span-1 text-gray-400">ИНН *</div>
      <div class="col-span-2">
        <inn-input v-model="deal.beneficiary.inn"/>
      </div>
      <div class="col-span-1 text-gray-400">ОГРН *</div>
      <div class="col-span-2">
        <ogrn-input v-model="deal.beneficiary.ogrn"/>
      </div>
      <div class="col-span-1 text-gray-400">КПП *</div>
      <div class="col-span-2">
        <kpp-input v-model="deal.beneficiary.kpp"/>
      </div>
      <div class="col-span-1 text-gray-400">Наименование *</div>
      <div class="col-span-2">
        <yo-input v-model="deal.beneficiary.fullName"/>
      </div>
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters, mapMutations} from "vuex";
import {priceFilter} from "@/js/api/filters/filters";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import {
  DealProductType
} from "@app/modules/CRM/Enum/EnumList";
import ApiListService from "@/js/api/List/ListService";
import KppInput from "@app/components/KppInput.vue";

export default {
  name: "DealSection",
  components: {
    KppInput,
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
    }),
    ...mapActions({
      deleteDeal: 'deal/deleteDeal',
      toggleRemovableAgent: 'deal/toggleRemovableAgent',
    }),
    loadLists() {
      ApiListService.dealProductPurpose().then(list => this.dealProductPurpose = list)
    },
    loadPurchase() {
      this.deal = {...this.deal, purchaseNumber: null }
      this.$loader.show()
      this.$server.post('/purchase/search', { link: this.deal.purchaseLink }).then(response => {
        let deal = { ...this.deal, purchaseNumber: response.data.data.number };
        if (!!response.data.data.subject) {
          deal = { ...deal, procurementObject: response.data.data.subject };
        }
        if (!!response.data.data.beneficiary) {
          let beneficiary = { ...deal.beneficiary };
          if (!!response.data.data.beneficiary.fullName) {
            beneficiary = { ...beneficiary, fullName: response.data.data.beneficiary.fullName };
          }
          if (!!response.data.data.beneficiary.inn) {
            beneficiary = { ...beneficiary, inn: response.data.data.beneficiary.inn };
          }
          if (!!response.data.data.beneficiary.kpp) {
            beneficiary = { ...beneficiary, kpp: response.data.data.beneficiary.kpp };
          }
          if (!!response.data.data.beneficiary.ogrn) {
            beneficiary = { ...beneficiary, ogrn: response.data.data.beneficiary.ogrn };
          }
          deal = { ...deal, beneficiary };
        }
        this.fillDeal(deal);
      }).finally(() => this.$loader.hide());
    },
  },
}
</script>
