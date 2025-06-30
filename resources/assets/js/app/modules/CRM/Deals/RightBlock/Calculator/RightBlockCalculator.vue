<template>
  <div class="p-4 mt-2 grid grid-cols-3 gap-2 calculator-scroll">
    <div class="col-span-1 text-gray-400 flex items-center">№ Закупки</div>
    <div class="col-span-2">
      <input
        v-model="form.procurementNumber"
        placeholder="Введите номер закупки"
      />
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
          value="1.5"
          v-model="form.antidemping"
          name="antidemping"
        />
        1.5×
      </label>
      <label class="flex items-center gap-1">
        <input
          type="radio"
          value="2"
          v-model="form.antidemping"
          name="antidemping"
        />
        2×
      </label>
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Срок действия гарантии</div>
    <div class="col-span-2 flex items-center gap-4">
      <yo-date-picker
        v-model="form.dateFrom"
        format="DD.MM.YYYY"
        placeholder="с"
      />
      <span>по</span>
      <yo-date-picker
        v-model="form.dateTo"
        format="DD.MM.YYYY"
        placeholder="по"
      />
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

    <div class="col-span-1 text-gray-400 flex items-start pt-1">Параметры</div>
    <div class="col-span-2 flex flex-col gap-2 text-gray-600">
      <label><input type="checkbox" v-model="form.forCustomer" /> Гарантия по форме заказчика</label>
      <label><input type="checkbox" v-model="form.onPaper" /> Требуется оригинал на бумаге</label>
      <label><input type="checkbox" v-model="form.hasAdvance" /> Наличие аванса</label>
    </div>

    <div class="col-span-1 text-gray-400 flex items-center">Доп. параметры</div>
    <div class="col-span-2">
      <yo-select
        v-model="form.extraParam"
        :list="extraParams"
        placeholder="Выберите значение"
      />
    </div>

    <div class="col-span-1 text-gray-400 flex items-start pt-1">Проблемы клиента</div>
    <div class="col-span-2">
      <div class="flex flex-col gap-1 mb-2 text-gray-600">
        <label v-for="problem in clientProblems" :key="problem">
          <input type="checkbox" v-model="selectedProblems" :value="problem" />
          {{ problem }}
        </label>
      </div>
      <div class="flex items-center gap-2">
        <yo-input
          class="w-full"
          v-model="customProblemInput"
          placeholder="Добавить кастомную проблему"
        />
        <span v-tooltip="{content: 'Добавить проблему'}" class="cursor-pointer" @click="addCustomProblem">
          <i class="pi pi-plus-circle text-lg" />
        </span>
      </div>
    </div>

    <div class="col-span-3 flex justify-end gap-3 mt-4">
      <yo-button class="btn-gray" @click="clearForm">Очистить</yo-button>
      <yo-button @click="calculate">Рассчитать</yo-button>
    </div>
  </div>
</template>



<script>
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";

export default {
  name: "RightBlockCalculator",
  components: {
    YoDatePicker,
    YoSelect,
  },
  data() {
    return {
      form: {
        procurementNumber: '',
        guaranteeAmount: '',
        antidemping: '1.5',
        dateFrom: null,
        dateTo: null,
        procurementType: null,
        guaranteeType: null,
        forCustomer: false,
        onPaper: false,
        hasAdvance: false,
        extraParam: null,
      },
      procurementTypes: [
        { value: '44-ФЗ', label: '44-ФЗ' },
        { value: '223-ФЗ', label: '223-ФЗ' },
        { value: 'Коммерческие', label: 'Коммерческие' },
      ],
      guaranteeTypes: [
        { value: 'execution', label: 'Гарантия исполнения контракта' },
        { value: 'bid', label: 'Гарантия обеспечения заявки' },
        { value: 'advance', label: 'Гарантия возврата аванса' },
      ],
      extraParams: [
        { value: 'forCustomer', label: 'Гарантия в пользу заказчика' },
        { value: 'withCollateral', label: 'Гарантия с залогом' },
        { value: 'withoutFinancials', label: 'Без предоставления отчетности' },
      ],
      clientProblems: [
        'Нет выручки',
        'Нет поручителя',
        'Неаккредитованный заказчик',
        'Малый оборот',
        'Слабая отчетность',
      ],
      selectedProblems: [],
      customProblemInput: '',
    };
  },
  computed: {
    days() {
      if (!this.form.dateFrom || !this.form.dateTo) return 0;
      const from = new Date(this.form.dateFrom);
      const to = new Date(this.form.dateTo);
      const diff = to - from;
      return diff > 0 ? Math.ceil(diff / (1000 * 60 * 60 * 24)) : 0;
    },
  },
  methods: {
    clearForm() {
      this.form = {
        procurementNumber: '',
        guaranteeAmount: '',
        antidemping: '1.5',
        dateFrom: null,
        dateTo: null,
        procurementType: null,
        guaranteeType: null,
        forCustomer: false,
        onPaper: false,
        hasAdvance: false,
        extraParam: null,
      };
      this.selectedProblems = [];
      this.customProblemInput = '';
    },
    calculate() {
      console.log('🔍 Рассчитываем...', {
        form: this.form,
        problems: this.selectedProblems,
      });
      // TODO: вставить реальную бизнес-логику расчета
    },
    addCustomProblem() {
      const trimmed = this.customProblemInput.trim();
      if (trimmed && !this.selectedProblems.includes(trimmed)) {
        this.selectedProblems.push(trimmed);
        this.customProblemInput = '';
      }
    },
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

.btn-gray:hover
// .btn-gray:focus
{
  background: #e5e7eb !important; // чуть темнее для эффекта наведения
  color: #222 !important;
}

</style>
