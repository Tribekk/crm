<template>
  <validation-observer ref="validationObserver" class="box" tag="div">
    <div class="flex items-center px-5 py-5 sm:py-3 border-b">
      <h2 class="font-medium text-base mr-auto">
        Профиль
      </h2>
    </div>
    <div v-if="agent" class="p-5">
      <div class="grid grid-cols-12 gap-2">
        <div class="col-span-12 lg:col-span-12 2xl:col-span-5">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="agent.shortName"
              :has-errors="validation.hasErrors"
              label="Наименование"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 2xl:col-span-7">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="agent.fullName"
              :has-errors="validation.hasErrors"
              label="Полное наименование"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-3">
          <yo-validation v-slot="validation" :rules="{required: true, validInn: true}">
            <yo-inn
              v-model="agent.inn"
              :has-errors="validation.hasErrors"
              label="ИНН"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-3">
          <yo-validation v-slot="validation" :rules="{validBik: true, required: true}">
            <yo-bank-bik
              v-model="agent.bankBik"
              v-on:update:bank="updateBankInfo"
              @input="resetBankInfo"
              :has-errors="validation.hasErrors"
              label="БИК"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-6">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="agent.bankName"
              v-tooltip="'Поле автоматически заполняется после ввода БИК'"
              :has-errors="validation.hasErrors"
              :disabled="true"
              label="Наименование банка"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 md:col-span-4">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-bank-account-number
              v-model="agent.accountNumber"
              :has-errors="validation.hasErrors"
              label="Р/С"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 md:col-span-4">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="agent.bankAccountNumber"
              v-tooltip="'Поле автоматически заполняется после ввода БИК'"
              :has-errors="validation.hasErrors"
              :disabled="true"
              label="Кор. счет"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 md:col-span-4">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-select
              v-model="agent.taxationSystem"
              :list="['ОСН', 'УСН']"
              :has-errors="validation.hasErrors"
              label="Система налогообложения"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 md:col-span-12">
          <yo-input
            v-model="agent.address"
            label="Юридический адрес"
          />
        </div>
        <div class="col-span-12 sm:col-span-6 md:col-span-4">
          <yo-input
            v-model="agent.lastName"
            label="Фамилия руководителя"
            placeholder="Введите фамилию"
          />
        </div>
        <div class="col-span-12 sm:col-span-6 md:col-span-4">
          <yo-input
            v-model="agent.firstName"
            label="Имя"
          />
        </div>
        <div class="col-span-12 sm:col-span-6 md:col-span-4">
          <yo-input
            v-model="agent.middleName"
            label="Отчество"
          />
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-4">
          <yo-input
            v-model="agent.position"
            label="Должность руководителя"
          />
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-4">
          <yo-input
            v-model="agent.basedOn"
            label="Руководитель действует на основании"
            placeholder="Введите значение"
          />
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-4">
          <yo-validation v-slot="validation" :rules="{validPhone: true}">
            <yo-phone
              v-model="agent.phone"
              :has-errors="validation.hasErrors"
              label="Телефон"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-4">
          <yo-validation v-slot="validation" :rules="{validBirthDate: true}">
            <yo-date
              v-model="agent.birthDate"
              :has-errors="validation.hasErrors"
              label="Дата рождения"
            />
          </yo-validation>
        </div>
        <div
          v-if="agent?.inn && agent.inn.length === 10"
          class="col-span-12 sm:col-span-6 2xl:col-span-4"
        >
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="agent.kpp"
              :has-errors="validation.hasErrors"
              label="КПП"
            />
          </yo-validation>
        </div>
      </div>

    </div>
    <div class="p-5">
      <button
        @click="saveMainInfo"
        type="button"
        class="btn btn-primary"
      >
        Сохранить
      </button>
      <button type="button" @click="resetForm" class="btn">Отмена</button>
    </div>
  </validation-observer>
</template>

<script>
import ApiAgentService from "@/api/AgentService";
import mixin from "@/modules/Admin/Agents/Show/mixin";
import {localize} from 'vee-validate';
import { format } from "date-fns";
import { extend, ValidationObserver } from 'vee-validate';
import YoValidation from "@/components/_ui/YoValidation.vue";
import YoBankBik from "@/components/_ui/Specific/YoBankBik.vue";
import {validBik, validInn, validPhone} from "@/util/validate/custom-rules";
import ru_not from "@/util/validate/messages-empty.json";
import {required, regex} from "vee-validate/dist/rules";
import YoInput from "@/components/_ui/YoInput.vue";
import YoSelect from "@/components/_ui/YoSelect.vue";
import YoPhone from "@/components/_ui/Specific/YoPhone.vue";
import YoDate from "@/components/_ui/YoDate.vue";
import YoInn from "@/components/_ui/Specific/YoInn.vue";
import YoBankAccountNumber from "@/components/_ui/Specific/YoBankAccountNumber.vue";

extend("validBik", validBik);
extend("validInn", validInn);
extend("validPhone", validPhone);
extend("regex", regex);
extend("required", required);
extend("validBirthDate", (value) => {
    let date = new Date();

    let maxDate = format(date.setFullYear(date.getFullYear() - 18), 'yyyy-MM-dd');
    let minDate = format(date.setFullYear(date.getFullYear() - 90), 'yyyy-MM-dd');

    if (new Date(value).getTime() < new Date(maxDate).getTime() && new Date(value).getTime() > new Date(minDate).getTime()) {
      return true;
    }
    return 'Допустимый возраст от 18 до 90 лет'
  }
);

localize("ru_not", ru_not);

export default {
  name: 'BasicInfo',
  props: {
    agent: {
      required: true
    }
  },
  mixins: [mixin],
  components: {
    YoBankAccountNumber,
    YoInn, YoDate, YoPhone, YoSelect, YoInput, YoBankBik, YoValidation, ValidationObserver},
  data() {
    return {
      originAgent: {},
      date: null,
      minDate: null,
      maxDate: null,
    }
  },
  computed: {
    isCurator() {
      return true;
    }
  },
  methods: {
    async saveMainInfo() {
      const passed = await this.$refs.validationObserver.validate();
      if (!passed) {
        return;
      }

      this.$loader.show();
      try {
        const result = await ApiAgentService.update(this.agent.id, this.agent);
        if (result) {
          this.originAgent = {...this.agent};
          this.$toast.success('Изменения сохранены');
        }
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },
    async resetForm() {
      this.agent = {...this.originAgent};
    },
    updateBankInfo(bankInfo) {
      this.agent.bankName = bankInfo?.name || null;
      this.agent.bankAccountNumber = bankInfo?.ks || null;
    },
    resetBankInfo() {
      this.agent.bankName = '';
      this.agent.bankAccountNumber = '';
    },
  },
  created() {
    this.date = new Date();
    this.maxDate = format(this.date.setFullYear(this.date.getFullYear() - 18), 'yyyy-MM-dd');
    this.minDate = format(this.date.setFullYear(this.date.getFullYear() - 90), 'yyyy-MM-dd');
  }
};
</script>

<style scoped>

</style>
