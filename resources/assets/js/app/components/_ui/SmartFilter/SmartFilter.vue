<template>
  <div v-if="isShow !== true" class="row">
    <div class="col-12 text-right">
      <button :class="{ __open: isShow }" class="btn btn-sm" @click="toggleFilter">
        <i class="pi pi-search text-black text-sm mx-1"></i>
      </button>
    </div>
  </div>
  <div v-else id="agentProfileSetting" :class="{'box-gray':disabled}" class="box mb-4">
    <div class="flex items-center px-5 py-5 sm:py-3 border-b">
      <h2 class="font-medium text-base mr-auto">
        Поиск и фильтрация
      </h2>
    </div>
    <div class="p-5">
      <div v-for="(item, i) in items" :key="i" class="mt-2 grid grid-cols-12 gap-2">
        <div class="col-span-3">
          <yo-select
            v-model="item.filter"
            :disabled="disabled"
            :list="filterTypes(item.filter)"
            class="flex-1"
          />
        </div>
        <div class="col-span-8">
          <template v-if="item.filter && !!list[item.filter]">
            <yo-select
              v-if="list[item.filter].type === 'select' || list[item.filter].type === 'select-checkbox'"
              v-model="item.value"
              :disabled="disabled"
              :list="list[item.filter].options"
            />
            <yo-multi-select
              v-else-if="list[item.filter].type === 'multiselect'"
              v-model="item.value"
              :disabled="disabled"
              :multiple="true"
              :options="list[item.filter].options"
              option-key="label"
              placeholder=""
              value-key="value"
            />
            <yo-date-picker
              v-else-if="list[item.filter].type === 'date'"
              v-model="item.value"
              :disabled="disabled"
              format="DD.MM.YYYY"
              placeholder="дд.мм.гггг"
            />
            <yo-currency-input
              v-else-if="list[item.filter].type === 'price'"
              v-model="item.value"
              :disabled="disabled"
            />
            <yo-checkbox
              v-else-if="list[item.filter].type === 'checkbox'"
              v-model="item.value"
              :disabled="disabled"
              class="mb-2"
            />
            <date-range
              v-else-if="list[item.filter].type === 'date-range'"
              v-model="item.value"
              :disabled="disabled"
              format="DD.MM.YYYY"
              placeholder="дд.мм.гггг"
            />
            <yo-input v-else v-model="item.value" :disabled="disabled"/>
          </template>
          <yo-input v-else v-model="item.value" :disabled="disabled"/>
        </div>
        <div class="col-span-1 text-right">
          <button
            v-tooltip="{content:'удалить параметр фильтрации'}"
            :disabled="disabled"
            class="btn btn-light"
            @click="remove(i)"
          >
            <i class="pi pi-times text-black text-sm mx-1"></i>
          </button>
        </div>
      </div>
      <div class="row mt-4 gap-4 items-end">
        <div class="col-12 text-right">
          <button v-if="canSetFilter" :disabled="disabled" class="btn btn-primary _sm ml-2 h-initial"
                  @click="saveAndSetFilter">
            Применить
          </button>
          <button v-if="canSetFilter" :disabled="disabled" class="btn btn-error _sm ml-2 h-initial"
                  @click="clearFilter">
            Очистить
          </button>
          <button :disabled="disabled" class="btn _outline-light _sm ml-2 h-initial" @click="addFilter">
            Добавить параметр фильтрации
          </button>
          <button :class="{ __open: isShow }" class="btn _outline-light _sm ml-2 h-initial" @click="toggleFilter">
            Свернуть панель
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import YoField from "@app/components/_ui/YoField.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import DateRange from "@app/components/_ui/DateRange.vue";

export default {
  name: 'SmartFilter',
  components: {
    DateRange,
    YoDatePicker,
    YoMultiSelect,
    YoSelect,
    YoField

  },
  props: {
    list: {
      type: Object,
      required: true,
    },
    name: {
      type: String,
      required: true,
    },
    disabled: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      isShow: false,
      items: [],
    };
  },
  created() {
    this.isShow = (sessionStorage.getItem(this.storageKeyShow) ?? 'false') === 'true';
    if (sessionStorage.getItem(this.storageKeyItems)) {
      this.items = JSON.parse(sessionStorage.getItem(this.storageKeyItems));
    }
    this.setFilter();
  },
  computed: {
    canSetFilter() {
      return this.items.filter(item => item.value !== null && String(item.value).trim() !== '').length !== 0;
    },
    filter() {
      let filter = {};
      this.items.filter(item => item.value !== null && String(item.value).trim() !== '' && !!this.list[item.filter]).forEach((item) => {
        if (this.list[item.filter].type === 'select-checkbox') {
          filter[item.value] = true;
          return 1;
        }
        if (this.list[item.filter].type === 'multiselect') {
          filter[item.filter] = Object.values(item.value).map(option => option.value);
          return 1;
        }
        if (this.list[item.filter].type === 'date-range') {
          filter[item.filter] = {
            from: item.value.from ?? null,
            to: item.value.to ?? null,
          };
          return 1;
        }
        filter[item.filter] = item.value;
      });
      return filter;
    },
    storageKeyShow() {
      return `${this.name}.filter.show`;
    },
    storageKeyItems() {
      return `${this.name}.filter.items`;
    },
  },
  methods: {
    setFilter() {
      if (!this.canSetFilter) {
        this.$emit('change', {});
      }
      this.$emit('change', this.filter);
    },
    saveAndSetFilter() {
      sessionStorage.setItem(this.storageKeyItems, JSON.stringify(this.items));
      this.setFilter();
    },
    clearFilter() {
      this.items = [];
      this.saveAndSetFilter();
    },
    addFilter() {
      this.items.push({filter: null, value: null});
    },
    remove(index) {
      this.items.splice(index, 1);
      if (this.items.length === 0) {
        this.clearFilter();
      }
    },
    toggleFilter() {
      this.isShow = !this.isShow;
      sessionStorage.setItem(this.storageKeyShow, this.isShow);
    },
    filterTypes(type) {
      const used = this.items.filter(item => item.filter !== type).map(item => item.filter);
      return Object.values(this.list).filter(item => !used.includes(item.value));
    },
    queryFilter(query) {
      this.items = Object.keys(query).filter(key => !!this.list[key]).map(key => {
        let value = query[key];
        if (this.list[key].type === 'multiselect') {
          const options = value.split(',');
          value = this.list[key].options.filter(option => options.includes(option.value));
        }
        if (this.list[key].type === 'date-range') {
          const options = value.split(';');
          value = {
            from: options[0] ?? null,
            to: options[1] ?? null
          }
        }
        return {filter: key, value}
      });
      if (this.items.length === 0) {
        return false;
      }
      this.setFilter();
      return true;
    },
  },
};
</script>

