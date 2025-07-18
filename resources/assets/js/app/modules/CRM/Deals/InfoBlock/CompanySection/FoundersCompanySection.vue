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
    <div v-for="(founder, i) in deal.company.entity.founders" :key="i" class="p-4 grid grid-cols-3 gap-2">
      <div class="col-span-2 text-gray-400 text-left">
        <template v-if="isEditable">
          <button
            v-if="showFounderIndex !== i"
            @click="show(i)"
            v-tooltip="'Редактировать данные учредителя'"
            class="btn-link cursor-pointer text-primary text-decoration-underline text-left"
            :class="{'opacity-25': founder.removable}"
          >
            <span :class="{'text-danger':isEmptyFounderName(founder)}">
              {{ getFounderName(founder) }}
            </span>
          </button>
          <button
            v-else
            @click="hide"
            v-tooltip="'Скрыть данные учредителя'"
            class="btn-link cursor-pointer text-primary text-decoration-underline text-left"
          >
            <span :class="{'text-danger':isEmptyFounderName(founder)}">
              {{ getFounderName(founder) }}
            </span>
          </button>
        </template>
        <template v-else>
          <span :class="{'text-danger':isEmptyFounderName(founder)}">
            {{ getFounderName(founder) }}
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
          <template v-if="founder.type === FounderType.PERSON.id">
            <div class="mt-2 grid grid-cols-3 gap-2">
              <div class="col-span-1 text-gray-400 flex items-center">Фамилия *</div>
              <div class="col-span-2">
                <yo-input
                  v-model="founder.person.lastName"
                  placeholder="Фамилия"
                  @input="fioChange(i)"
                  :disabled="founder.removable"
                />
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">Имя *</div>
              <div class="col-span-2">
                <yo-input v-model="founder.person.firstName" placeholder="Имя" :disabled="founder.removable"/>
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">Отчество *</div>
              <div class="col-span-2">
                <yo-input v-model="founder.person.middleName" placeholder="Отчество" :disabled="founder.removable"/>
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">ИНН *</div>
              <div class="col-span-2">
                <inn-input v-model="founder.person.inn" :disabled="founder.removable"/>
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
                <passport-series-input v-model="founder.person.documentSeries" :disabled="founder.removable"/>
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">Номер *</div>
              <div class="col-span-2">
                <passport-number-input v-model="founder.person.documentNumber" :disabled="founder.removable"/>
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">Код подразделения *</div>
              <div class="col-span-2">
                <passport-code-input v-model="founder.person.documentCode" :disabled="founder.removable"/>
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">Кем выдан *</div>
              <div class="col-span-2">
                <yo-input v-model="founder.person.documentIssued" placeholder="Кем выдан"
                          :disabled="founder.removable"/>
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">Дата выдачи *</div>
              <div class="col-span-2">
                <yo-date-picker
                  v-model="founder.person.documentDate"
                  format="DD.MM.YYYY"
                  placeholder="дд.мм.гггг"
                  position="right"
                  :disabled="founder.removable"
                />
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">Дата рождения</div>
              <div class="col-span-2">
                <yo-date-picker
                  v-model="founder.person.birthDate"
                  format="DD.MM.YYYY"
                  placeholder="дд.мм.гггг"
                  position="right"
                  :disabled="founder.removable"
                />
              </div>
            </div>
          </template>
          <template v-else-if="founder.type === FounderType.FOREIGNER.id">
            <div class="mt-2 grid grid-cols-3 gap-2">
              <div class="col-span-1 text-gray-400 flex items-center">Наименование организации *</div>
              <div class="col-span-2">
                <yo-input
                  v-model="founder.company.fullName"
                  placeholder="Наименование организации"
                  :disabled="founder.removable"
                />
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">Страна</div>
              <div class="col-span-2">
                <yo-input
                  v-model="founder.company.country"
                  placeholder="Страна"
                  :disabled="founder.removable"
                />
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">Адрес</div>
              <div class="col-span-2">
                <yo-input
                  v-model="founder.company.address"
                  placeholder="Страна"
                  :disabled="founder.removable"
                />
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">ОКСМ</div>
              <div class="col-span-2">
                <yo-input
                  v-model="founder.company.oksm"
                  placeholder="ОКСМ"
                  :disabled="founder.removable"
                />
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">Регистрационный код</div>
              <div class="col-span-2">
                <yo-input
                  v-model="founder.company.registrationCode"
                  placeholder="Регистрационный код"
                  :disabled="founder.removable"
                />
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">Регистрирующий орган</div>
              <div class="col-span-2">
                <yo-input
                  v-model="founder.company.registrationAgency"
                  placeholder="Регистрирующий орган"
                  :disabled="founder.removable"
                />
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
            </div>
          </template>
          <template v-else>
            <div class="mt-2 grid grid-cols-3 gap-2">
              <div class="col-span-1 text-gray-400 flex items-center">Наименование организации *</div>
              <div class="col-span-2">
                <yo-input
                  v-model="founder.company.fullName"
                  placeholder="Наименование организации"
                  :disabled="founder.removable"
                />
              </div>
              <div class="col-span-1 text-gray-400 flex items-center">ИНН *</div>
              <div class="col-span-2">
                <inn-input
                  v-model="founder.company.country"
                  placeholder="Страна"
                  :disabled="founder.removable"
                />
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
            </div>
          </template>
        </div>
      </template>
    </div>
  </div>
</template>
<script>
import {mapGetters, mapMutations} from "vuex";
import PassportSeriesInput from "@app/components/Passport/PassportSeriesInput.vue";
import PassportNumberInput from "@app/components/Passport/PassportNumberInput.vue";
import PassportCodeInput from "@app/components/Passport/PassportCodeInput.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import {fioSplit} from "@app/util/helper";
import {FounderType} from "@/js/api/Enums/EnumList";

export default {
  name: "FoundersCompanySection",
  components: {YoDatePicker, PassportCodeInput, PassportNumberInput, PassportSeriesInput},
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
    },
  },
  data() {
    return {
      showFounderIndex: null,
      FounderType
    };
  },
  methods: {
    ...mapMutations({
      addFounderFromBlueprint: 'deal/addFounderFromBlueprint',
      restoreFounderByIndex: 'deal/restoreFounderByIndex',
      removeFounderByIndex: 'deal/removeFounderByIndex',
    }),
    isEmptyFounderName(founder) {
      if (founder.type === FounderType.PERSON.id) {
        return !founder.person.lastName && !founder.person.firstName && !founder.person.middleName;
      }
      return !founder.company.fullName;
    },
    getFounderName(founder) {
      if (founder.type === FounderType.PERSON.id) {
        return `${founder.person.lastName} ${founder.person.firstName} ${founder.person.middleName}`;
      }
      return founder.company.fullName;
    },
    fioChange(i) {
      let founder = { ...this.deal.company.entity.founders[i] };
      let fio = fioSplit(founder.person.lastName);
      if (!fio) return;
      founder.person.lastName = fio.lastName;
      founder.person.firstName = fio.firstName;
      founder.person.middleName = fio.middleName;
      this.deal.company.entity.founders.splice(i, 1, founder)
    },
    add() {
      this.addFounderFromBlueprint();
      this.showFounderIndex = this.deal.company.entity.founders.length - 1;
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
