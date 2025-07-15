<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Учредители
        <button
          v-if="isEditable"
          @click="add"
          class="btn-link ml-2 cursor-pointer"
          v-tooltip="'Добавить учредителя'"
        >
          <i class="pi pi-plus-circle text-lg mr-2"/>
        </button>
      </div>
    </div>
    <div v-for="(founder, i) in company.entity.founders" class="p-4 grid grid-cols-3 gap-2">
      <div class="col-span-2 text-gray-400 text-left">
        <template v-if="isEditable">
          <button
            v-if="showFounderIndex !== i"
            @click="show(i)"
            v-tooltip="'Редактировать данные учредителя'"
            class="btn-link cursor-pointer text-primary text-decoration-underline text-left"
            :class="{'opacity-25': founder.removable}"
          >
          <span class="text-danger" v-if="!founder.lastName && !founder.firstName && !founder.middleName">
            Не указано имя учредителя
          </span>
            <span v-else>
            {{ founder.lastName }} {{ founder.firstName }} {{ founder.middleName }}
          </span>
          </button>
          <button
            v-else
            @click="hide"
            v-tooltip="'Скрыть данные учредителя'"
            class="btn-link cursor-pointer text-primary text-decoration-underline text-left"
          >
            <span class="text-danger" v-if="!founder.lastName && !founder.firstName && !founder.middleName">
              Не указано имя учредителя
            </span>
            <span v-else>
              {{ founder.lastName }} {{ founder.firstName }} {{ founder.middleName }}
            </span>
          </button>
        </template>
        <template v-else>
          <span class="text-danger" v-if="!founder.lastName && !founder.firstName && !founder.middleName">
            Не указано имя учредителя
          </span>
          <span v-else>
            {{ founder.lastName }} {{ founder.firstName }} {{ founder.middleName }}
          </span>
        </template>
      </div>
      <div class="col-span-1 text-gray-400 text-right items-center flex justify-end">
        {{ founder.share }}%
        <template v-if="isEditable">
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
            @click="restoreFounderByIndex(i)"
            class="btn-link ml-4 text-warning cursor-pointer"
            v-tooltip="'Восстановить учредителя'"
          >
            <i class="pi pi-refresh"/>
          </button>
          <button
            v-else
            @click="removeFounderByIndex(i)"
            class="btn-link ml-4 text-danger cursor-pointer"
            v-tooltip="'Удалить учредителя'"
          >
            <i class="pi pi-trash"/>
          </button>
        </template>
      </div>
      <template v-if="isEditable">
        <div v-show="showFounderIndex === i" class="col-span-4" :class="{ 'opacity-25': founder.removable }">
          <div class="mt-2 grid grid-cols-3 gap-2">
            <div class="col-span-1 text-gray-400 flex items-center">Фамилия *</div>
            <div class="col-span-2">
              <yo-input
                v-model="founder.lastName"
                placeholder="Фамилия"
                @input="fioChange(i)"
                :disabled="founder.removable"
              />
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Имя *</div>
            <div class="col-span-2">
              <yo-input v-model="founder.firstName" placeholder="Имя" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Отчество *</div>
            <div class="col-span-2">
              <yo-input v-model="founder.middleName" placeholder="Отчество" :disabled="founder.removable"/>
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
              <passport-series-input v-model="founder.documentSeries" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Номер *</div>
            <div class="col-span-2">
              <passport-number-input v-model="founder.documentNumber" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Код подразделения *</div>
            <div class="col-span-2">
              <passport-code-input v-model="founder.documentCode" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Кем выдан *</div>
            <div class="col-span-2">
              <yo-input v-model="founder.documentIssued" placeholder="Кем выдан" :disabled="founder.removable"/>
            </div>
            <div class="col-span-1 text-gray-400 flex items-center">Дата выдачи *</div>
            <div class="col-span-2">
              <yo-date-picker
                v-model="founder.documentDate"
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

import {mapGetters, mapMutations} from "vuex";
import {fioSplit, isIp} from "@app/util/helper";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import PassportSeriesInput from "@app/components/Passport/PassportSeriesInput.vue";
import PassportNumberInput from "@app/components/Passport/PassportNumberInput.vue";
import PassportCodeInput from "@app/components/Passport/PassportCodeInput.vue";

export default {
  name: "FoundersSection",
  components: {YoDatePicker, PassportCodeInput, PassportNumberInput, PassportSeriesInput},
  data() {
    return {
      showFounderIndex: null,
    };
  },
  computed: {
    ...mapGetters({
      company: 'company/company',
    }),
    isEditable() {
      return true;
    }
  },
  methods: {
    ...mapMutations({
      addFounderFromBlueprint: 'company/addFounderFromBlueprint',
      restoreFounderByIndex: 'company/restoreFounderByIndex',
      removeFounderByIndex: 'company/removeFounderByIndex',
    }),
    fioChange(i) {
      let founder = { ...this.company.entity.founders[i] };
      let fio = fioSplit(founder.lastName);
      if (!fio) return;
      founder.lastName = fio.lastName;
      founder.firstName = fio.firstName;
      founder.middleName = fio.middleName;
      this.company.entity.founders.splice(i, 1, founder)
    },
    add() {
      this.addFounderFromBlueprint();
      this.showFounderIndex = this.company.entity.founders.length - 1;
    },
    show(i) {
      this.showFounderIndex = i;
    },
    hide() {
      this.showFounderIndex = null;
    },
  },
}
</script>
