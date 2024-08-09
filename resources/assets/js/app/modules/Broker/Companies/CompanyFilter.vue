<template>
  <div v-if="showFilter !== true" class="row">
    <div class="col-12 text-right">
      <button @click="toggleFilter" class="btn _outline-light _sm ml-2 h-initial" :class="{ __open: showFilter }">
        <svg-filter class="lucide w-4 h-4 mr-0"/>
      </button>
    </div>
  </div>
  <div v-else class="box" id="agentProfileSetting">
    <div class="flex items-center px-5 py-5 sm:py-3 border-b">
      <h2 class="font-medium text-base mr-auto">
        Поиск и фильтрация
      </h2>
    </div>
    <div class="p-5">
      <div v-for="(item, i) in items" :key="i" class="mt-2 flex gap-4 items-end">
        <yo-field class="setting-field col-span-6 flex grid grid-cols-12 w-100 md:flex-col xl:flex-row">
          <yo-select
            v-model="item.filter"
            :list="filterTypes(item.filter)"
            class="flex-1"
          />
        </yo-field>
        <yo-field class="setting-field col-span-6 flex grid grid-cols-12 w-100 md:flex-col xl:flex-row">
          
          <template v-if="item.filter && allFilters[item.filter].type">
            <yo-select
              v-if="allFilters[item.filter].type === 'select' || allFilters[item.filter].type === 'select-checkbox'"
              :list="allFilters[item.filter].options"
              v-model="item.value"
            />
            <yo-multi-select
              v-if="allFilters[item.filter].type === 'multiselect'"
              v-model="item.value"
              :options="allFilters[item.filter].options"
              option-key="label"
              value-key="value"
              placeholder="Выберите одно или несколько значений"
              :multiple="true"
            />
            <yo-date-picker
              v-if="allFilters[item.filter].type === 'date'"
              v-model="item.value"
              format="DD.MM.YYYY"
              placeholder="дд.мм.гггг"
            />
            <yo-currency-input
              v-if="allFilters[item.filter].type === 'price'"
              v-model="item.value"
            />
            <yo-checkbox
              v-if="allFilters[item.filter].type === 'checkbox'"
              v-model="item.value"
              class="mb-2"
            />
          </template>
          <yo-input v-else v-model="item.value"/>
        </yo-field>
      </div>
      <div class="row mt-4 gap-4 items-end">
        <div class="col-12 text-right">
          <button v-if="canSetFilter" @click="saveFilter" class="btn btn-primary _sm ml-2 h-initial">
            Применить
          </button>
          <button v-if="canSetFilter" @click="clearFilter" class="btn btn-error _sm ml-2 h-initial">
            Очистить
          </button>
          <button @click="addFilter" class="btn _outline-light _sm ml-2 h-initial">
            Добавить параметр фильтрации
          </button>
          <button @click="toggleFilter" class="btn _outline-light _sm ml-2 h-initial" :class="{ __open: showFilter }">
            Свернуть панель
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import SvgFilter from "@/components/svg/SvgFilter.vue";
import YoField from "@/components/_ui/YoField.vue";
import YoSelect from "@/components/_ui/YoSelect.vue";
import YoInput from "@/components/_ui/YoInput.vue";
import YoDatePicker from "@/components/_ui/YoDatePicker/DatePickerFacade.vue";
import YoCurrencyInput from "@/components/_ui/YoCurrencyInput.vue";
import YoMultiSelect from "@/components/_ui/YoMultiSelect.vue";
import YoCheckbox from "@/components/_ui/YoCheckbox.vue";

export default {
  name: 'CompanyFilter',
  components: {YoCheckbox, YoMultiSelect, YoCurrencyInput, YoDatePicker, YoInput, YoSelect, YoField, SvgFilter},
  props: {
    value: {
      required: true,
    },
  },
  data() {
    return {
      showFilter: false,
      items: [],
      allFilters: {
        inn: {label: 'ИНН', value: 'inn'},
        name: {label: 'Наименование содержит', value: 'name'},
        statuses: {
          label: 'Статусы',
          value: 'statuses',
          type: 'multiselect',
          options: [
            {label: 'Действующая', value: 0},
            {label: 'В процессе реорганизации', value: 1},
            {label: 'В процессе ликвидации', value: 2},
            {label: 'В процессе банкротства', code: 3},
            {label: 'Ликвидированная', value: 4}
          ],
        },
        gos: {
          label: 'Государственные компании',
          value: 'gos',
          type: 'select-checkbox',
          options: [
            {label: 'Исключить государственные компании', value: 'is_gos_exclude',},
            {label: 'Только государственные компании', value: 'is_gos_only'}
          ]
        },
        date_reg_from: {
          label: 'Дата регистрации, с',
          value: 'date_reg_from',
          type: 'date',
        },
        date_reg_to: {
          label: 'Дата регистрации, по',
          value: 'date_reg_to',
          type: 'date',
        },
        revenue_from: {
          label: 'Выручка (тыс. руб.), с',
          value: 'revenue_from',
          type: 'price',
        },
        revenue_to: {
          label: 'Выручка (тыс. руб.), по',
          value: 'revenue_to',
          type: 'price',
        },
        profit_from: {
          label: 'Прибыль (тыс. руб.), с',
          value: 'profit_from',
          type: 'price',
        },
        profit_to: {
          label: 'Прибыль (тыс. руб.), по',
          value: 'profit_to',
          type: 'price',
        },
        contract_count_from: {
          label: 'Выиграно закупок (шт.), с',
          value: 'contract_count_from',
          type: 'price',
        },
        contract_count_to: {
          label: 'Выиграно закупок (шт.), по',
          value: 'contract_count_to',
          type: 'price',
        },
        contract_completed_count_from: {
          label: 'Исполнено контрактов (шт.), с',
          value: 'contract_completed_count_from',
          type: 'price',
        },
        contract_completed_count_to: {
          label: 'Исполнено контрактов (шт.), по',
          value: 'contract_completed_count_to',
          type: 'price',
        },
        contract_sum_from: {
          label: 'Сумма контрактов (шт.), с',
          value: 'contract_sum_from',
          type: 'price',
        },
        contract_sum_to: {
          label: 'Сумма контрактов (шт.), по',
          value: 'contract_sum_to',
          type: 'price',
        },
      },
    };
  },
  created() {
    this.showFilter = (localStorage.getItem('broker.companies.filter.show') ?? 'false') === 'true';
    if (localStorage.getItem('broker.companies.filter.items')) {
      this.items = JSON.parse(localStorage.getItem('broker.companies.filter.items'));
    }
    this.setFilter();
  },
  computed: {
    canSetFilter() {
      return this.items.filter(item => item.value).length !== 0;
    },
    filter() {
      let filter = {};
      this.items.forEach((item) => {
        if (this.allFilters[item.filter].type === 'select-checkbox') {
          filter[item.value] = true;
          return 1;
        }
        if (this.allFilters[item.filter].type === 'multiselect') {
          filter[item.filter] = Object.values(item.value).map(option => option.value);
          return 1;
        }
        filter[item.filter] = item.value;
      });
      return filter;
    },
  },
  methods: {
    setFilter() {
      if (!this.canSetFilter) {
        this.$emit('change', {});
      }
      this.$emit('change', this.filter);
    },
    saveFilter() {
      localStorage.setItem('broker.companies.filter.items', JSON.stringify(this.items));
      this.setFilter();
    },
    clearFilter() {
      this.items = [];
      this.saveFilter();
    },
    addFilter() {
      this.items.push({filter: null, value: null});
    },
    toggleFilter() {
      this.showFilter = !this.showFilter;
      localStorage.setItem('broker.companies.filter.show', this.showFilter);
    },
    filterTypes(type) {
      const used = this.items.filter(item => item.filter !== type).map(item => item.filter);
      return Object.values(this.allFilters).filter(item => !used.includes(item.value));
    },
  },
};
</script>

