<template>
  <div class="box mb-4" :class="{'box-gray':disabled}">
    <div class="flex items-center px-5 py-5 sm:py-3 border-b">
      <h2 class="font-medium text-base mr-auto">
        Внешний вид таблицы
      </h2>
    </div>
    <div class="p-5">
      <yo-multi-select
        v-model="items"
        :options="list"
        option-key="label"
        value-key="value"
        placeholder="Выберите одно или несколько значений"
        :multiple="true"
        :disabled="disabled"
      />
      <div class="row mt-4 gap-4 items-end">
        <div class="col-12 text-right">
          <button @click="saveAndSet" :disabled="disabled"
                  class="btn btn-primary _sm ml-2 h-initial">
            Применить
          </button>
<!--          <button @click="clear" :disabled="disabled"-->
<!--                  class="btn btn-error _sm ml-2 h-initial">-->
<!--            Очистить-->
<!--          </button>-->
          <button @click="$emit('hide')" class="btn _outline-light _sm ml-2 h-initial">
            Свернуть панель
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import YoField from "@app/components/_ui/YoField.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoMultiSelect from "@app/components/_ui/YoMultiSelect.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import YoDateRange from "@app/components/_ui/YoDateRange.vue";

export default {
  name: 'ColumnsManager',
  components: {
    YoDateRange,
    YoDatePicker,
    YoMultiSelect,
    YoSelect,
    YoField
  },
  props: {
    list: {
      type: Array,
      required: true,
    },
    default: {
      type: Array,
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
      items: [],
    };
  },
  created() {
    let items = this.default;
    if (localStorage.getItem(this.storageKeyItems)) {
      items = JSON.parse(localStorage.getItem(this.storageKeyItems));
    }
    this.items = items;
    this.set();
  },
  computed: {
    storageKeyItems() {
      return `${this.name}.columns.items`;
    },
  },
  methods: {
    set() {
      this.$emit('change', this.items);
    },
    saveAndSet() {
      localStorage.setItem(this.storageKeyItems, JSON.stringify(this.items));
      this.set();
    },
    clear() {
      this.items = [];
      this.saveAndSet();
    },
  },
};
</script>

