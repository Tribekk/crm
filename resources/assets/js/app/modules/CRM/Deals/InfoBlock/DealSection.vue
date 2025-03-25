<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">Наименование сделки *</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.title"
          placeholder="Введите наименование"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">Дата создания *</div>
      <div class="col-span-2">
        <span class="text-sm text-gray-400">{{ deal.createdAt | dateTimeFilter }}</span>
      </div>
      <div class="col-span-1 text-gray-400">Дата оплаты *</div>
      <div class="col-span-2">
        <span v-if="!!deal.paidFor" class="text-sm text-gray-400">
          {{ deal.paidFor | dateTimeFilter }}
        </span>
        <span v-else class="text-sm text-gray-400">
          -
        </span>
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
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">Тип БГ *</div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.productPurpose"
          :list="dealProductPurpose"
          option-key="title"
          value-key="value"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Сумма БГ
        <span v-if="!deal.creditSum"> *</span>
      </div>
      <div class="col-span-2">
        <yo-currency-input
            v-model="deal.execSum"
            :disabled="!!deal.creditSum || !isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Сумма кредита
        <span v-if="!deal.execSum"> *</span>
      </div>
      <div class="col-span-2">
        <yo-currency-input
            v-model="deal.creditSum"
            :disabled="!!deal.execSum || !isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Ссылка на закупку
        <span v-if="!deal.purchaseContractNumber && deal.productType !== DealProductType.KBG.id">*</span>
      </div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.purchaseLink"
          @change="loadPurchase"
          :disabled="!!deal.purchaseContractNumber || !isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">
        Номер договора
        <span v-if="!deal.purchaseLink">*</span>
      </div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.purchaseContractNumber"
          :disabled="!!deal.purchaseLink || !isEditable"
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
        <yo-input
          v-model="deal.procurementObject"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">Срок продукта *</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="deal.warrantyEndDate"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
          :disabled="!isEditable"
        />
      </div>
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Заказчик
      </div>
      <div class="col-span-1 text-gray-400">ИНН *</div>
      <div class="col-span-2">
        <inn-search
          ref="innSearch"
          v-model="deal.beneficiary.inn"
          @update="innUpdate"
          :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400">ОГРН *</div>
      <div class="col-span-2">
        <ogrn-input v-model="deal.beneficiary.ogrn" :disabled="!isEditable"/>
      </div>
      <div class="col-span-1 text-gray-400">КПП *</div>
      <div class="col-span-2">
        <kpp-input v-model="deal.beneficiary.kpp" :disabled="!isEditable"/>
      </div>
      <div class="col-span-1 text-gray-400">Наименование *</div>
      <div class="col-span-2">
        <yo-input v-model="deal.beneficiary.fullName" :disabled="!isEditable"/>
      </div>
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters, mapMutations} from "vuex";
import {dateTimeFilter, priceFilter} from "@/js/api/filters/filters";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import {
  CompanySourceType, DealClientType,
  DealProductType
} from "@app/modules/CRM/Enum/EnumList";
import ApiListService from "@/js/api/List/ListService";
import KppInput from "@app/components/KppInput.vue";
import InnSearch from "@app/components/InnSearch.vue";

export default {
  name: "DealSection",
  components: {
    InnSearch,
    KppInput,
    YoDatePicker,
    YoSelect,
    ContactValues,
  },
  filters: {
    priceFilter,
    dateTimeFilter,
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
    }),
    isNewDeal() {
      return this.$route.name === 'crm-new-deal'
    },
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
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
      sourceCompanyId: null,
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
      const beneficiary = {
        ...this.deal.beneficiary,
        inn: company.inn,
        ogrn: company.ogrn,
        kpp: company.kpp,
        shortName: company.shortName,
        fullName: company.fullName,
        address: company.address,
        registrationDate: company.registrationDate,
      }
      this.fillDeal({
        ...this.deal,
        beneficiary: beneficiary
      })
    },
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
