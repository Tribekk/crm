<template>
  <div class="p-4 mt-2 grid grid-cols-3 gap-2 calculator-scroll">
    <div class="col-span-1 text-gray-400 flex items-center">№ Закупки</div>
    <div class="col-span-2">
      <input v-model="form.procurementNumber" placeholder="Введите номер закупки" type="text"/>
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Сумма гарантии</div>
    <div class="col-span-2">
      <yo-currency-input v-model="form.guaranteeAmount" />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Антидемпинг</div>
    <div class="col-span-2 flex gap-4 items-center">
      <label class="flex items-center gap-1">
        <input
          type="radio"
          :checked="form.antidemping === '1.5'"
          @click="toggleAntidemping('1.5')"
          name="antidemping"
        />
        1.5×
      </label>
      <label class="flex items-center gap-1">
        <input
          type="radio"
          :checked="form.antidemping === '2'"
          @click="toggleAntidemping('2')"
          name="antidemping"
        />
        2×
      </label>
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Срок действия гарантии</div>
    <div class="col-span-2 flex items-center gap-4">
      <yo-date-picker v-model="form.dateFrom" format="DD.MM.YYYY" placeholder="с" />
      <span>по</span>
      <yo-date-picker v-model="form.dateTo" format="DD.MM.YYYY" placeholder="по" />
      <span v-if="days > 0">Дней: {{ days }}</span>
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Вид закупки</div>
    <div class="col-span-2">
      <yo-select v-model="form.procurementType" :list="procurementTypes" />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Вид гарантии</div>
    <div class="col-span-2">
      <yo-select v-model="form.guaranteeType" :list="guaranteeTypes" />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Заказчик</div>
    <div class="col-span-2">
      <yo-select v-model="form.customer" :list="customers" />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Требования к рейтингу</div>
    <div class="col-span-2">
      <yo-select v-model="form.ratingRequirement" :list="ratingOptions" />
    </div>

    <div class="col-span-1 text-gray-400 flex items-start pt-1">Параметры</div>
    <div class="col-span-2 flex flex-col gap-2 text-gray-600">
      <label><input type="checkbox" v-model="form.forCustomer" /> Гарантия по форме заказчика</label>
      <label><input type="checkbox" v-model="form.onPaper" /> Требуется оригинал на бумаге</label>
      <label><input type="checkbox" v-model="form.hasAdvance" /> Наличие аванса</label>
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Доп. параметры</div>
    <div class="col-span-2">
      <yo-select v-model="form.extraParam" :list="extraParams" placeholder="Выберите значение" />
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Проблемы клиента</div>
    <div class="col-span-2">
      <yo-multi-select
        v-model="form.clientProblems"
        :options="problemOptions"
        option-key="label"
        value-key="value"
        placeholder="Выберите значение"
        :multiple="true"
      />
    </div>

    <div class="col-span-3 flex justify-end gap-3 mt-4">
      <button class="btn btn-sm btn-gray" @click="clearForm">Очистить</button>
      <button class="btn btn-sm btn-primary" @click="calculate">Рассчитать</button>
    </div>

    <!-- рассчитываем банки (с огурцами) -->
    <div class="p-4 mt-4">
      <BankResults :banks="banks" :calculated="calculated" />
    </div>
  </div>
</template>

<script>
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import { mapGetters } from 'vuex';
import BankResults from './components/BankResults.vue';


export default {
  name: "RightBlockCalculator",
  components: {
    YoDatePicker,
    YoSelect,
    YoMultiSelect,
    BankResults,
  },
  data() {
    return {
      form: {
        procurementNumber: '',
        guaranteeAmount: '',
        antidemping: null,
        dateFrom: null,
        dateTo: null,
        procurementType: null,
        guaranteeType: null,
        forCustomer: false,
        onPaper: false,
        hasAdvance: false,
        extraParam: null,
        customer: null,
        ratingRequirement: null,
        clientProblems: [],
      },
      procurementTypes: [
        { value: '44-ФЗ', label: '44-ФЗ' },
        { value: '223-ФЗ', label: '223-ФЗ' },
        { value: '615пп/185фз', label: '615пп/185фз' },
        { value: 'Коммерческие', label: 'Коммерческие' },
      ],
      guaranteeTypes: [
        { value: 'execution', label: 'Гарантия исполнения контракта' },
        { value: 'bid', label: 'Гарантия обеспечения заявки' },
        { value: 'advance', label: 'Гарантия возврата аванса' },
      ],
      customers: [
        { value: 'rosatom', label: 'Госкорпорация "Росатом"' },
        { value: 'gazprom', label: 'ПАО "Газпром"' },
        { value: 'rosneft', label: 'НК "Роснефть"' },
      ],
      ratingOptions: [
        { value: 'none', label: 'Без требований' },
        { value: 'A', label: 'Не ниже A' },
        { value: 'BBB', label: 'Минимум BBB' },
      ],
      extraParams: [
        { value: 'forCustomer', label: 'Гарантия в пользу заказчика' },
        { value: 'withCollateral', label: 'Гарантия с залогом' },
        { value: 'withoutFinancials', label: 'Без предоставления отчетности' },
      ],
      problemOptions: [
        { value: 'no_revenue', label: 'Нет выручки' },
        { value: 'no_guarantor', label: 'Нет поручителя' },
        { value: 'unaccredited', label: 'Неаккредитованный заказчик' },
        { value: 'low_turnover', label: 'Малый оборот' },
        { value: 'weak_reporting', label: 'Слабая отчетность' },
      ],
      banks: [],
      calculated: false,
    };
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
    }),
    days() {
      if (!this.form.dateFrom || !this.form.dateTo) return 0;
      const from = new Date(this.form.dateFrom);
      const to = new Date(this.form.dateTo);
      const diff = to - from;
      return diff > 0 ? Math.ceil(diff / (1000 * 60 * 60 * 24)) : 0;
    },
  },
  mounted() {
  const { deal } = this;

    this.form.guaranteeAmount = deal.execSum ?? '';
    this.form.procurementNumber = deal.purchaseNumber ?? '';
    this.form.procurementType = deal.productType ?? null;
    this.form.guaranteeType = deal.productPurpose ?? null;
    this.form.customer = deal.beneficiary?.fullName ?? null;
    this.form.dateTo = deal.warrantyEndDate ?? null;
  },
  methods: {
    clearForm() {
      this.form = {
        procurementNumber: '',
        guaranteeAmount: '',
        antidemping: null,
        dateFrom: null,
        dateTo: null,
        procurementType: null,
        guaranteeType: null,
        forCustomer: false,
        onPaper: false,
        hasAdvance: false,
        extraParam: null,
        customer: null,
        ratingRequirement: null,
        clientProblems: [],
      };
      this.calculated = false;
    },
    async calculate() {
      try {
        const response = await axios.get(`/calculator/deal/${this.deal.id}/banks`);
        this.banks = response.data.data;
      } catch (e) {
        console.error('Ошибка при расчёте банков:', e);
        this.banks = [];
      } finally {
        this.calculated = true;
      }
    },
    toggleAntidemping(value) {
      this.form.antidemping = this.form.antidemping === value ? null : value;
    }
  },
};
</script>

<style scoped lang="scss">
.calculator-scroll {
  max-height: 70vh;
  overflow-y: auto;
}

.btn-gray {
  background: #f3f4f6 !important;
  color: #444 !important;
  border: 1px solid #ccc !important;
}

.btn-gray:hover {
  background: #e5e7eb !important;
  color: #222 !important;
}
</style>
