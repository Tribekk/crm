<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Учредители
        <button
          v-if="!readonly"
          @click="add"
          class="btn-link ml-2 cursor-pointer"
          v-tooltip="'Добавить учредителя'"
        >
          <i class="pi pi-plus-circle text-lg mr-2"/>
        </button>
      </div>
    </div>
    <div v-for="(founder, i) in contact.entity.founders" class="p-4 grid grid-cols-3 gap-2">
      <div class="col-span-2 text-gray-400 text-left">
        <template v-if="!readonly">
          <button
            v-if="showFounderIndex !== i"
            @click="show(i)"
            v-tooltip="'Редактировать данные учредителя'"
            class="btn-link cursor-pointer text-primary text-decoration-underline text-left"
            :class="{'opacity-25': founder.removable}"
          >
          <span class="text-danger" v-if="!founder.last_name && !founder.first_name && !founder.middle_name">
            Не указано имя учредителя
          </span>
            <span v-else>
            {{ founder.last_name }} {{ founder.first_name }} {{ founder.middle_name }}
          </span>
          </button>
          <button
            v-else
            @click="hide"
            v-tooltip="'Скрыть данные учредителя'"
            class="btn-link cursor-pointer text-primary text-decoration-underline text-left"
          >
            <span class="text-danger" v-if="!founder.last_name && !founder.first_name && !founder.middle_name">
              Не указано имя учредителя
            </span>
            <span v-else>
              {{ founder.last_name }} {{ founder.first_name }} {{ founder.middle_name }}
            </span>
          </button>
        </template>
        <template v-else>
          <span class="text-danger" v-if="!founder.last_name && !founder.first_name && !founder.middle_name">
            Не указано имя учредителя
          </span>
          <span v-else>
            {{ founder.last_name }} {{ founder.first_name }} {{ founder.middle_name }}
          </span>
        </template>
      </div>
      <div class="col-span-1 text-gray-400 text-right items-center flex justify-end">
        {{ founder.share }}%
        <template v-if="!readonly">
          <button
            v-if="showFounderIndex !== i"
            @click="show(i)"
            class="btn-link ml-2 cursor-pointer"
            v-tooltip="'Редактировать данные учредителя'"
          >
            <i class="pi pi-angle-down"/>
          </button>
          <button
            v-else
            @click="hide"
            class="btn-link ml-2 cursor-pointer"
            v-tooltip="'Скрыть данные учредителя'"
          >
            <i class="pi pi-angle-up"/>
          </button>
          <button
            v-if="!!founder.removable"
            @click="restore(i)"
            class="btn-link ml-4 text-warning cursor-pointer"
            v-tooltip="'Восстановить учредителя'"
          >
            <i class="pi pi-refresh"/>
          </button>
          <button
            v-else
            @click="remove(i)"
            class="btn-link ml-4 text-danger cursor-pointer"
            v-tooltip="'Удалить учредителя'"
          >
            <i class="pi pi-trash"/>
          </button>
        </template>
      </div>
      <template v-if="!readonly">
        <div v-show="showFounderIndex === i" class="col-span-4" :class="{ 'opacity-25': founder.removable }">
          <div class="mt-2 grid grid-cols-3 gap-2">
            <div class="col-span-1 text-gray-400 flex items-center">Фамилия *</div>
            <div class="col-span-2">
              <yo-input
                v-model="founder.last_name"
                placeholder="Фамилия"
                @input="fioChange(i)"
                :disabled="founder.removable"
              />
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Имя *</div>
            <div class="col-span-2">
              <yo-input v-model="founder.first_name" placeholder="Имя" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Отчество *</div>
            <div class="col-span-2">
              <yo-input v-model="founder.middle_name" placeholder="Отчество" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">ИНН *</div>
            <div class="col-span-2">
              <inn-input v-model="founder.inn" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Доля *</div>
            <div class="col-span-2">
              <input
                v-model="founder.share"
                type="number"
                step="0.00001"
                min="0"
                max="100"
                placeholder="0.00"
                :disabled="founder.removable"
              >
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Паспорт серия *</div>
            <div class="col-span-2">
              <passport-series-input v-model="founder.document_series" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Номер *</div>
            <div class="col-span-2">
              <passport-number-input v-model="founder.document_number" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Код подразделения *</div>
            <div class="col-span-2">
              <passport-code-input v-model="founder.document_code" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Кем выдан *</div>
            <div class="col-span-2">
              <yo-input v-model="founder.document_issued" placeholder="Кем выдан" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Дата выдачи *</div>
            <div class="col-span-2">
              <yo-date-picker
                v-model="founder.document_date"
                format="DD.MM.YYYY"
                placeholder="дд.мм.гггг"
                position="right"
                :disabled="founder.removable"
              />
            </div>
          </div>
        </div>
      </template>
    </div>
  </div>
</template>
<script>

import InnSearch from "@app/components/InnSearch/CompanySearch.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import {mapGetters} from "vuex";
import PassportCodeInput from "@app/components/Passport/PassportCodeInput.vue";
import PassportNumberInput from "@app/components/Passport/PassportNumberInput.vue";
import PassportSeriesInput from "@app/components/Passport/PassportSeriesInput.vue";
import {fioSplit} from "@app/util/helper";
import _ from "lodash";

export default {
  name: "FoundersCompanySection",
  components: {PassportSeriesInput, PassportNumberInput, PassportCodeInput, YoDatePicker, InnSearch},
  data() {
    return {
      showFounderIndex: null,
      founderBlueprint: {
        fio: 'Новый учредитель',
        document_code: null,
        document_date: null,
        document_issued: null,
        document_number: null,
        document_series: null,
        inn: null,
        first_name: null,
        last_name: null,
        middle_name: null,
        share: 0
      },
    };
  },
  props: {
    contact: {
      type: Object,
      required: true
    },
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    readonly() {
      return !this.$store.getters['user/hasPermission']('agent.write')
        || (!!this.contact.owner_id && this.contact.owner_id !== this.userId)
    },
  },
  methods: {
    fioChange(i) {
      let founder = { ...this.contact.entity.founders[i] };
      let fio = fioSplit(founder.last_name);
      if (!fio) return;
      founder.last_name = fio.last_name;
      founder.first_name = fio.first_name;
      founder.middle_name = fio.middle_name;
      this.contact.entity.founders.splice(i, 1, founder)
    },
    add() {
      const founder = _.cloneDeep(this.founderBlueprint)
      this.contact.entity.founders.push(founder)
      this.showFounderIndex = this.contact.entity.founders.length - 1
    },
    remove(index) {
      const item = {...this.contact.entity.founders[index], removable: true};
      this.contact.entity.founders.splice(index, 1, item);
    },
    restore(index) {
      const item = {...this.contact.entity.founders[index], removable: false};
      this.contact.entity.founders.splice(index, 1, item);
    },
    show(i) {
      this.showFounderIndex = i;
    },
    hide() {
      this.showFounderIndex = null;
    },
  },
  watch: {},
}
</script>

<style scoped>
/* Все инпуты */
::v-deep(.yo-input input),
::v-deep(.passport-series-input input),
::v-deep(.passport-number-input input),
::v-deep(.passport-code-input input),
::v-deep(.yo-currency-input input),
::v-deep(.datepicker__input) {
  height: 2.25rem;
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.5rem;
  box-sizing: border-box;
}
</style>
